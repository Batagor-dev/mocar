$(function(){
    const formEl = $('#role-form');
    const treeEl = $('#roles-tree');
    const ajax = formEl.data('ajax');

    function createJsTree(data)
    {
        treeEl.jstree({
            'core' : { 'data' : data },
            "plugins" : ["checkbox"]
        });
    }

    const $loadingBtn = $(`
        <div class="d-flex justify-content-center">
            <button class="btn btn-primary dt-loading" type="button" disabled>
                <span class="spinner-border spinner-border-sm" aria-hidden="true"></span>
                <span role="status">Loading...</span>
            </button>
        </div>
    `).hide();

    $.ajax({
        url: ajax,
        type: 'POST',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function(){
            formEl.before($loadingBtn);
            $loadingBtn.show();
        },
        success:function(res){
            createJsTree(res);
        },
        complete:function(){
            $loadingBtn.remove();
        },
        error:function(xhr, error,status){
            console.error("XHR : ",xhr);
        }
    })

    formEl.submit(function(e){
        var instance = treeEl.jstree(true); // Get the instance of the tree
        var checkedNodes = instance.get_checked(); // Get all checked nodes

        var selectedIds = []; // This will hold the IDs of the checked nodes
        $.each(checkedNodes, function (index, node) {
            var nodeData = instance.get_node(node); // Get the node data
            if (!nodeData.children) {
                // If the node does not have children, add it to the selectedIds array
                selectedIds.push(node);
            } else {
                // If the node has children, check if any child is checked
                var hasCheckedChildren = false;
                $.each(nodeData.children, function (index, child) {
                    if (instance.is_checked(child)) {
                        hasCheckedChildren = true; // If any child is checked, set the flag to true
                        return false; // Break the loop
                    }
                });
                if (!hasCheckedChildren) {
                    // If the node does not have any checked children, add it to the selectedIds array
                    selectedIds.push(node);
                }
            }
        });

        // Now you have an array of IDs of the checked nodes that do not have any checked children

        $('#permissions-input').val(selectedIds.join(',')); // Send to backend
    });
});

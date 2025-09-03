$(function () {
    $('select[data-toggle="select2"]').each(function(index, el){
        const selectEL       = $(el);
        const placeholder    = selectEL.data('toggle-placeholder');
        const ajax           = selectEL.data('toggle-url');
        const multiple       = selectEL.data('toggle-multiple') !== undefined && selectEL.data('toggle-multiple') !== null;
        const oldIds         = selectEL.data('toggle-old') || [];

        if(!selectEL.data('select2')){
            selectEL.select2({
                placeholder: placeholder,
                allowClear: true,
                multiple: multiple,
                ajax: ajax ? {
                    url : ajax,
                    type : 'POST',
                    dataType : "json",
                    delay : 250,
                    data : function(params){
                        if (params.term && params.term.trim() !== '') {
                            return {
                                _token: $('meta[name="csrf-token"]').attr('content'),
                                search: params.term
                            };
                        } else {
                            return false;
                        }
                    },
                    processResults: function(data){
                        return {
                            results: data.map(function(item){
                                return item;
                            }),
                        }
                    },
                    cache: true
                } : null,
            });

            // Load old/edit value
            if (oldIds.length) {
                $.ajax({
                    url:ajax,
                    method:"POST",
                    data:{
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        ids: oldIds
                    },
                    error:function(error){
                        // console.error(error);
                    },
                    success:function(res){
                        // console.log(res);
                        res.forEach(item => {
                            const option = new Option(item.text, item.id, true, true);
                            selectEL.append(option);
                        });
                    }
                })
                selectEL.trigger('change');
            }
        }
    });
});

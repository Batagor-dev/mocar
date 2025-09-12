$(function(){
    const editorElement = document.getElementById('thumbnail-editor');
    if(editorElement){
        var quill = new Quill(editorElement, {
            theme: 'snow',
            placeholder: 'Tulis artikel di sini...',
            modules: {
                toolbar: [
                    [{ 'header': [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    ['link', 'image'],
                    ['clean']
                ]
            }
        });

        // sync ke hidden input sebelum submit
        var form = editorElement.closest('form');
        form.addEventListener("submit", function () {
            document.getElementById('content').value = quill.root.innerHTML;
        });
    }
})

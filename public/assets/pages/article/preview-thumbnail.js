$(function(){
    document.getElementById('_thumbnail').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
            // Hapus preview lama kalau ada
            const oldPreview = document.getElementById('thumbnail-preview');
            if (oldPreview) {
                oldPreview.remove();
            }

            // Buat element <img> baru
            const img = document.createElement('img');
            img.id = 'thumbnail-preview';
            img.src = e.target.result;
            img.style.maxWidth = '300px';
            img.style.border = '1px solid #ccc';
            img.style.marginTop = '10px';
            img.style.borderRadius = '6px';
            img.style.display = 'block';

            // Sisipkan setelah input file
            event.target.insertAdjacentElement('afterend', img);
            }
            reader.readAsDataURL(file);
        }
    });
})

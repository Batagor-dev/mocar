$(function(){
    const profileImage = document.getElementById("profileImage");
    const cameraButton = document.getElementById("cameraButton");
    const uploadModal = new bootstrap.Modal(document.getElementById("uploadModal"));

    // Event ketika klik gambar
    profileImage.addEventListener("click", function() {
        uploadModal.show();
    });

    // Event ketika klik tombol kamera
    cameraButton.addEventListener("click", function() {
        uploadModal.show();
    });
})

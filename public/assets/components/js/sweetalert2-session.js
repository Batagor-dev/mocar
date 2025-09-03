document.addEventListener('DOMContentLoaded', () => {
    const success = window.__swal_success;
    const error   = window.__swal_error;

    if (success) {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: success,
            confirmButtonText: 'OK'
        });
    }

    if (error) {
        Swal.fire({
            icon: 'error',
            title: 'Terjadi Kesalahan',
            text: error,
            confirmButtonText: 'OK'
        });
    }
});

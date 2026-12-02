//

document.addEventListener('DOMContentLoaded', function () {

    // Konfirmasi sebelum menghapus karya
    const deleteForms = document.querySelectorAll('.delete-form');

    deleteForms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const yakin = confirm('Apakah kamu yakin ingin menghapus karya ini?');

            if (!yakin) {
                event.preventDefault();
            }
        });
    });

    // Menutup pesan notifikasi
    const alerts = document.querySelectorAll('.alert');

    alerts.forEach(function (alert) {
        const closeButton = alert.querySelector('.alert-close');

        if (closeButton) {
            closeButton.addEventListener('click', function () {
                alert.remove();
            });
        }
    });

});

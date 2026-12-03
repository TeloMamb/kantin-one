document.addEventListener('DOMContentLoaded', () => {
    const tableContainer = document.getElementById('canteensTableContainer');

    if (!tableContainer) return;

    // Konfirmasi perubahan status kantin
    tableContainer.addEventListener('submit', (event) => {
        const form = event.target.closest('.canteen-status-form');

        if (!form) return;

        event.preventDefault();

        Swal.fire({
            title: 'Konfirmasi',
            text: `Apakah Anda yakin ingin ${form.dataset.status} kantin "${form.dataset.name}"?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, lanjutkan',
            cancelButtonText: 'Batal',
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    });

    // Konfirmasi hapus kantin
    tableContainer.addEventListener('submit', (event) => {
        const form = event.target.closest('.canteen-delete-form');

        if (!form) return;

        event.preventDefault();

        Swal.fire({
            title: 'Hapus Kantin?',
            text: `Apakah Anda yakin ingin menghapus kantin "${form.dataset.name}"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#dc3545',
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    });
});

document.addEventListener('DOMContentLoaded', () => {
    const tableContainer = document.querySelector('#canteens-restore-table');

    if (!tableContainer) return;

    // Konfirmasi pemulihan kantin
    tableContainer.addEventListener('submit', (event) => {
        const form = event.target.closest('.canteen-restore-form');

        if (!form) return;

        event.preventDefault();

        Swal.fire({
            title: 'Pulihkan Kantin?',
            text: `Apakah Anda yakin ingin memulihkan kantin "${form.dataset.name}"?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, pulihkan',
            cancelButtonText: 'Batal',
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    });

    // Konfirmasi hapus permanen
    tableContainer.addEventListener('submit', (event) => {
        const form = event.target.closest('.canteen-force-delete-form');

        if (!form) return;

        event.preventDefault();

        Swal.fire({
            title: 'Hapus Permanen?',
            text: `Kantin "${form.dataset.name}" akan dihapus secara permanen dan tidak dapat dipulihkan.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus permanen',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#dc3545',
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    });
});

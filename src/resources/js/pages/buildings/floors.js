document.addEventListener('DOMContentLoaded', () => {
    initFloorManagement();
});

function initFloorManagement() {
    document.addEventListener('submit', (event) => {
        const statusForm = event.target.closest('.floor-status-form');

        if (!statusForm) return;

        event.preventDefault();

        const isActive = statusForm.dataset.active === '1';

        Swal.fire({
            title: isActive ? 'Nonaktifkan Lantai?' : 'Aktifkan Lantai?',
            text: isActive
                ? 'Lantai yang dinonaktifkan tidak dapat digunakan.'
                : 'Apakah Anda yakin ingin mengaktifkan lantai ini?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: isActive ? 'Ya, nonaktifkan' : 'Ya, aktifkan',
            cancelButtonText: 'Batal',
            confirmButtonColor: isActive ? '#dc3545' : '#198754',
        }).then((result) => {
            if (result.isConfirmed) {
                statusForm.submit();
            }
        });
    });

    document.addEventListener('submit', (event) => {
        const deleteForm = event.target.closest('.floor-delete-form');

        if (!deleteForm) return;

        event.preventDefault();

        Swal.fire({
            title: 'Hapus Lantai?',
            text: 'Lantai akan dipindahkan ke data terhapus. Anda yakin ingin melanjutkan?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#dc3545',
        }).then((result) => {
            if (result.isConfirmed) {
                deleteForm.submit();
            }
        });
    });

        // Konfirmasi pemulihan Lantai.
    document.addEventListener('submit', (event) => {
        const restoreForm = event.target.closest('.floor-restore-form');

        if (!restoreForm) return;

        event.preventDefault();

        Swal.fire({
            title: 'Pulihkan Lantai?',
            text: 'Lantai akan dipulihkan dan dikembalikan ke data lantai.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, pulihkan',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#198754',
        }).then((result) => {
            if (result.isConfirmed) {
                restoreForm.submit();
            }
        });
    });

    // Konfirmasi hapus permanen Lantai.
    document.addEventListener('submit', (event) => {
        const forceDeleteForm = event.target.closest('.floor-force-delete-form');

        if (!forceDeleteForm) return;

        event.preventDefault();

        Swal.fire({
            title: 'Hapus Lantai Permanen?',
            text: 'Data lantai tidak dapat dipulihkan kembali.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus permanen',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#dc3545',
        }).then((result) => {
            if (result.isConfirmed) {
                forceDeleteForm.submit();
            }
        });
    });
}

// ==========================================
// DATATABLES: FILTER MASTER KANTIN
// ==========================================
window.addEventListener('load', function () {
    const table = window.LaravelDataTables?.['canteens-table'];

    if (!table) {
        console.error('DataTables Master Kantin tidak ditemukan.');
        return;
    }

    const locationFilter = document.getElementById('canteenLocation');
    const statusFilter = document.getElementById('canteenStatus');
    const resetButton = document.getElementById('resetCanteenFilters');

    // ==========================================
    // DATATABLES: SATUKAN SEARCH DAN FILTER
    // ==========================================
    const filtersContainer = document.getElementById('canteenFilters');

    const searchContainer = document.querySelector(
        '#canteens-table_wrapper .dt-search'
    );

    if (filtersContainer && searchContainer) {

        // Jadikan area pencarian sebagai toolbar horizontal.
        searchContainer.classList.add(
            'd-flex',
            'flex-wrap',
            'align-items-center',
            'gap-2'
        );

        // Hilangkan margin bawaan label.
        const searchLabel = searchContainer.querySelector('label');

        if (searchLabel) {
            searchLabel.classList.add('mb-0');
        }

        // Atur lebar input pencarian.
        const searchInput = searchContainer.querySelector('input');

        if (searchInput) {
            searchInput.style.width = '260px';
        }

        // Masukkan filter tepat di samping pencarian.
        filtersContainer.classList.add(
            'd-flex',
            'flex-wrap',
            'align-items-center',
            'gap-2'
        );

        searchContainer.appendChild(filtersContainer);
    }

    // Filter berdasarkan perubahan pilihan.
    [locationFilter, statusFilter].forEach(filter => {
        if (!filter) return;

        filter.addEventListener('change', function () {
            table.ajax.reload();
        });
    });

    // Reset seluruh filter.
    if (resetButton) {
        resetButton.addEventListener('click', function () {

            // Reset filter lokasi dan status.
            if (locationFilter) locationFilter.value = '';
            if (statusFilter) statusFilter.value = '';

            // Reset input pencarian.
            const searchInput = document.querySelector(
                '#canteens-table_wrapper .dt-search input'
            );

            if (searchInput) {
                searchInput.value = '';
            }

            // Reset pencarian DataTables dan reload data.
            table.search('').draw();
        });
    }
});

// ==========================================
// SWEETALERT: ACTIVATE / DEACTIVATE CANTEEN
// ==========================================
document.addEventListener('submit', function (event) {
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
    }).then(result => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
});

// ==========================================
// SWEETALERT: DELETE CANTEEN
// ==========================================
document.addEventListener('submit', function (event) {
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
    }).then(result => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
});


// ==========================================
// DATATABLES: FILTER RESTORE KANTIN
// ==========================================
window.addEventListener('load', function () {
    const table = window.LaravelDataTables?.['canteens-restore-table'];

    if (!table) {
        console.error('DataTables Restore Kantin tidak ditemukan.');
        return;
    }

    const locationFilter = document.getElementById('restoreCanteenLocation');
    const resetButton = document.getElementById('resetRestoreCanteenFilters');

    // ==========================================
    // SATUKAN SEARCH DAN FILTER
    // ==========================================
    const filtersContainer = document.getElementById('restoreCanteenFilters');

    const searchContainer = document.querySelector(
        '#canteens-restore-table_wrapper .dt-search'
    );

    if (filtersContainer && searchContainer) {
        searchContainer.classList.add(
            'd-flex',
            'flex-wrap',
            'align-items-center',
            'gap-2'
        );

        const searchLabel = searchContainer.querySelector('label');

        if (searchLabel) {
            searchLabel.classList.add('mb-0');
        }

        const searchInput = searchContainer.querySelector('input');

        if (searchInput) {
            searchInput.style.width = '260px';
        }

        filtersContainer.classList.add(
            'd-flex',
            'flex-wrap',
            'align-items-center',
            'gap-2'
        );

        searchContainer.appendChild(filtersContainer);
    }

    // ==========================================
    // FILTER LOKASI
    // ==========================================
    if (locationFilter) {
        locationFilter.addEventListener('change', function () {
            table.ajax.reload();
        });
    }

    // ==========================================
    // RESET FILTER
    // ==========================================
    if (resetButton) {
        resetButton.addEventListener('click', function () {
            if (locationFilter) {
                locationFilter.value = '';
            }

            const searchInput = document.querySelector(
                '#canteens-restore-table_wrapper .dt-search input'
            );

            if (searchInput) {
                searchInput.value = '';
            }

            table.search('').draw();
        });
    }
});

// ==========================================
// SWEETALERT: RESTORE CANTEEN
// ==========================================
document.addEventListener('submit', function (event) {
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
    }).then(result => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
});

// ==========================================
// SWEETALERT: FORCE DELETE CANTEEN
// ==========================================
document.addEventListener('submit', function (event) {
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
    }).then(result => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
});


// ==========================================
// DATATABLES: FILTER KANTIN NONAKTIF
// ==========================================
window.addEventListener('load', function () {
    const table = window.LaravelDataTables?.['canteens-inactive-table'];

    if (!table) {
        console.error('DataTables Kantin Nonaktif tidak ditemukan.');
        return;
    }

    const locationFilter = document.getElementById('inactiveCanteenLocation');
    const resetButton = document.getElementById('resetInactiveCanteenFilters');

    // ==========================================
    // SATUKAN SEARCH DAN FILTER
    // ==========================================
    const filtersContainer = document.getElementById('inactiveCanteenFilters');

    const searchContainer = document.querySelector(
        '#canteens-inactive-table_wrapper .dt-search'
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
                '#canteens-inactive-table_wrapper .dt-search input'
            );

            if (searchInput) {
                searchInput.value = '';
            }

            table.search('').draw();
        });
    }
});


// ==========================================
// SWEETALERT: ACTIVATE CANTEEN
// ==========================================
document.addEventListener('submit', function (event) {
    const form = event.target.closest('.canteen-status-form');

    if (!form) return;

    event.preventDefault();

    Swal.fire({
        title: 'Aktifkan Kantin?',
        text: `Apakah Anda yakin ingin mengaktifkan kantin "${form.dataset.name}"?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, aktifkan',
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

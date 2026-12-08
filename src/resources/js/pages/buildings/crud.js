
document.addEventListener('DOMContentLoaded', () => {
    initFloorForm();
});

/*
|--------------------------------------------------------------------------
| Dynamic Floor Form - Create Building
|--------------------------------------------------------------------------
*/

function initFloorForm() {
    const addButton = document.getElementById('addFloorRow');
    const floorRows = document.getElementById('floorRows');

    if (!addButton || !floorRows) return;

    let floorIndex = 0;

    addButton.addEventListener('click', function () {
        const row = document.createElement('div');

        row.className = 'row g-2 align-items-end mb-3 floor-row';

        row.innerHTML = `
            <div class="col-md-3">
                <label class="form-label">Kode Lantai <span class="text-danger">*</span></label>
                <input type="text"
                    name="floors[${floorIndex}][code]"
                    class="form-control"
                    placeholder="Contoh: L1"
                    maxlength="30"
                    required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Nama Lantai <span class="text-danger">*</span></label>
                <input type="text"
                    name="floors[${floorIndex}][name]"
                    class="form-control"
                    placeholder="Contoh: Lantai 1"
                    maxlength="255"
                    required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Deskripsi</label>
                <input type="text"
                    name="floors[${floorIndex}][description]"
                    class="form-control"
                    placeholder="Deskripsi (opsional)">
            </div>

            <div class="col-md-2">
                <button type="button"
                    class="btn btn-outline-danger w-100 remove-floor-row">
                    <i class="fas fa-trash me-1"></i> Hapus
                </button>
            </div>
        `;

        floorRows.appendChild(row);

        floorIndex++;
    });

    floorRows.addEventListener('click', function (event) {
        const removeButton = event.target.closest('.remove-floor-row');

        if (removeButton) {
            removeButton.closest('.floor-row').remove();
        }
    });
}
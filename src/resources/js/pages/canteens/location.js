document.addEventListener('DOMContentLoaded', () => {
    const buildingSelect = document.getElementById('building_id');
    const floorSelect = document.getElementById('floor_id');

    if (!buildingSelect || !floorSelect) return;

    const updateFloors = (resetFloor = false) => {
        const buildingId = buildingSelect.value;
        const options = floorSelect.querySelectorAll('option[data-building-id]');

        options.forEach((option) => {
            const isAvailable = buildingId !== ''
                && option.dataset.buildingId === buildingId;

            option.hidden = !isAvailable;
            option.disabled = !isAvailable;
        });

        if (resetFloor) {
            floorSelect.value = '';
        }

        floorSelect.disabled = buildingId === '';
    };

    buildingSelect.addEventListener('change', () => {
        updateFloors(true);
    });

    // Menyesuaikan pilihan ketika halaman dibuka kembali
    updateFloors(false);
});

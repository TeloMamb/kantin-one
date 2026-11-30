<div class="d-flex justify-content-center gap-1">
    {{-- Pulihkan --}}
    <form action="{{ route('buildings.restore.action') }}"
          method="POST"
          class="building-restore-form">
        @csrf

        <input type="hidden" name="building_id" value="{{ $building->id }}">

        <button type="submit"
                class="btn btn-sm btn-outline-success"
                title="Pulihkan">
            <i class="fas fa-undo"></i>
        </button>
    </form>

    {{-- Hapus Permanen --}}
    <form action="{{ route('buildings.forceDelete') }}"
          method="POST"
          class="building-force-delete-form">
        @csrf

        <input type="hidden" name="building_id" value="{{ $building->id }}">

        <button type="submit"
                class="btn btn-sm btn-outline-danger"
                title="Hapus Permanen">
            <i class="fas fa-trash-alt"></i>
        </button>
    </form>
</div>
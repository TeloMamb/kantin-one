<div class="d-flex justify-content-center gap-1">
    {{-- Pulihkan Lantai --}}
    <form action="{{ route('buildings.floors.restore') }}"
          method="POST"
          class="floor-restore-form">
        @csrf

        <input type="hidden" name="floor_id" value="{{ $floor->id }}">

        <button type="submit"
                class="btn btn-sm btn-outline-success"
                title="Pulihkan">
            <i class="fas fa-undo"></i>
        </button>
    </form>

    {{-- Hapus Permanen --}}
    <form action="{{ route('buildings.floors.forceDelete') }}"
          method="POST"
          class="floor-force-delete-form">
        @csrf

        <input type="hidden" name="floor_id" value="{{ $floor->id }}">

        <button type="submit"
                class="btn btn-sm btn-outline-danger"
                title="Hapus Permanen">
            <i class="fas fa-trash-alt"></i>
        </button>
    </form>
</div>
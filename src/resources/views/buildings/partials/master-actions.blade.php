<div class="d-flex justify-content-center gap-1">
    {{-- Detail --}}
    <form action="{{ route('buildings.detail.select') }}" method="POST">
        @csrf
        <input type="hidden" name="building_id" value="{{ $building->id }}">
        <button type="submit" class="btn btn-sm btn-outline-info" title="Detail">
            <i class="fas fa-eye"></i>
        </button>
    </form>

    {{-- Tambah Lantai --}}
    <form action="{{ route('buildings.detail.select') }}" method="POST">
        @csrf
        <input type="hidden" name="building_id" value="{{ $building->id }}">
        <input type="hidden" name="open_floor_modal" value="1">

        <button type="submit" class="btn btn-sm btn-outline-success" title="Tambah Lantai">
            <i class="fas fa-layer-group"></i>
        </button>
    </form>

    {{-- Edit --}}
    <form action="{{ route('buildings.edit.select') }}" method="POST">
        @csrf
        <input type="hidden" name="building_id" value="{{ $building->id }}">
        <button type="submit" class="btn btn-sm btn-outline-primary" title="Edit">
            <i class="fas fa-edit"></i>
        </button>
    </form>

    {{-- Ubah Status --}}
    <form action="{{ route('buildings.status') }}" method="POST" class="building-status-form">
        @csrf
        <input type="hidden" name="building_id" value="{{ $building->id }}">
        <button type="submit" class="btn btn-sm btn-outline-warning" title="Nonaktifkan">
            <i class="fas fa-power-off"></i>
        </button>
    </form>
</div>
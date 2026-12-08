<div class="d-flex justify-content-center gap-1">
    {{-- Aktifkan --}}
    <form action="{{ route('buildings.status') }}" method="POST" class="building-status-form">
        @csrf
        <input type="hidden" name="building_id" value="{{ $building->id }}">
        <button type="submit" class="btn btn-sm btn-outline-success" title="Aktifkan">
            <i class="fas fa-power-off"></i>
        </button>
    </form>

    {{-- Hapus --}}
    <form action="{{ route('buildings.destroy') }}" method="POST" class="building-delete-form">
        @csrf
        <input type="hidden" name="building_id" value="{{ $building->id }}">
        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
            <i class="fas fa-trash"></i>
        </button>
    </form>
</div>
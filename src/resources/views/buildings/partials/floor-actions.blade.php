<div class="d-flex justify-content-center gap-1">

    @if ($floor->building?->is_active)

        {{-- Edit Lantai --}}
        <button type="button"
            class="btn btn-sm btn-outline-primary"
            data-bs-toggle="modal"
            data-bs-target="#editFloorModal-{{ $floor->id }}"
            title="Edit Lantai">
            <i class="fas fa-edit"></i>
        </button>

        {{-- Status Lantai --}}
        <form action="{{ route('buildings.floors.status') }}"
            method="POST"
            class="d-inline floor-status-form"
            data-active="{{ $floor->is_active ? '1' : '0' }}">
            @csrf

            <input type="hidden" name="floor_id" value="{{ $floor->id }}">

            <button type="submit"
                class="btn btn-sm {{ $floor->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}"
                title="{{ $floor->is_active ? 'Nonaktifkan Lantai' : 'Aktifkan Lantai' }}">
                <i class="fas {{ $floor->is_active ? 'fa-times' : 'fa-check' }}"></i>
            </button>
        </form>

        {{-- Hapus Lantai --}}
        <form action="{{ route('buildings.floors.destroy') }}"
            method="POST"
            class="d-inline floor-delete-form">
            @csrf
            @method('DELETE')

            <input type="hidden" name="floor_id" value="{{ $floor->id }}">

            <button type="submit"
                class="btn btn-sm btn-outline-danger"
                title="Hapus Lantai">
                <i class="fas fa-trash"></i>
            </button>
        </form>

    @else

        {{-- Gedung Induk Nonaktif --}}
        <span class="badge bg-secondary" title="Aktifkan gedung induk terlebih dahulu">
            <i class="fas fa-lock me-1"></i>Gedung Nonaktif
        </span>

    @endif

</div>
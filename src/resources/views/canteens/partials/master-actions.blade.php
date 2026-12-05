<div class="d-flex justify-content-center gap-1">

    {{-- Detail Kantin --}}
    <form action="{{ route('canteens.select-detail') }}" method="POST">
        @csrf
        <input type="hidden" name="canteen_id" value="{{ $canteen->id }}">

        <button type="submit"
            class="btn btn-sm btn-outline-info"
            title="Detail Kantin">
            <i class="fas fa-eye"></i>
        </button>
    </form>

    {{-- Edit Kantin --}}
    <form action="{{ route('canteens.select-edit') }}" method="POST">
        @csrf
        <input type="hidden" name="canteen_id" value="{{ $canteen->id }}">

        <button type="submit"
            class="btn btn-sm btn-outline-warning"
            title="Edit Kantin">
            <i class="fas fa-edit"></i>
        </button>
    </form>

    {{-- Relokasi Kantin --}}
    <form action="{{ route('canteens.select-relocation') }}" method="POST">
        @csrf
        <input type="hidden" name="canteen_id" value="{{ $canteen->id }}">

        <button type="submit"
            class="btn btn-sm btn-outline-primary"
            title="Relokasi Kantin">
            <i class="fas fa-map-marker-alt"></i>
        </button>
    </form>

    {{-- Ubah Status Kantin --}}
    <form action="{{ route('canteens.toggle-status') }}"
        method="POST"
        class="canteen-status-form"
        data-name="{{ $canteen->name }}"
        data-status="menonaktifkan">
        @csrf
        <input type="hidden" name="canteen_id" value="{{ $canteen->id }}">

        <button type="submit"
            class="btn btn-sm btn-outline-secondary"
            title="Nonaktifkan Kantin">
            <i class="fas fa-ban"></i>
        </button>
    </form>

</div>

<div class="d-flex justify-content-center gap-1">

    {{-- Aktifkan Kantin --}}
    <form action="{{ route('canteens.toggle-status') }}"
        method="POST"
        class="canteen-status-form"
        data-name="{{ $canteen->name }}"
        data-status="mengaktifkan">
        @csrf

        <input type="hidden" name="canteen_id" value="{{ $canteen->id }}">

        <button type="submit"
            class="btn btn-sm btn-outline-success"
            title="Aktifkan Kantin">
            <i class="fas fa-check"></i>
        </button>
    </form>

    {{-- Hapus Kantin --}}
    <form action="{{ route('canteens.destroy') }}"
        method="POST"
        class="canteen-delete-form"
        data-name="{{ $canteen->name }}">
        @csrf

        <input type="hidden" name="canteen_id" value="{{ $canteen->id }}">

        <button type="submit"
            class="btn btn-sm btn-outline-danger"
            title="Hapus Kantin">
            <i class="fas fa-trash"></i>
        </button>
    </form>

</div>

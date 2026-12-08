<div class="d-flex justify-content-center gap-1">

    {{-- Pulihkan Kantin --}}
    <form action="{{ route('canteens.restore.action') }}"
        method="POST"
        class="canteen-restore-form"
        data-name="{{ $canteen->name }}">
        @csrf

        <input type="hidden" name="canteen_id" value="{{ $canteen->id }}">

        <button type="submit"
            class="btn btn-sm btn-outline-success"
            title="Pulihkan Kantin">
            <i class="fas fa-undo"></i>
        </button>
    </form>

    {{-- Hapus Permanen --}}
    <form action="{{ route('canteens.forceDelete') }}"
        method="POST"
        class="canteen-force-delete-form"
        data-name="{{ $canteen->name }}">
        @csrf

        <input type="hidden" name="canteen_id" value="{{ $canteen->id }}">

        <button type="submit"
            class="btn btn-sm btn-outline-danger"
            title="Hapus Permanen">
            <i class="fas fa-trash-alt"></i>
        </button>
    </form>

</div>

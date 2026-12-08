<form action="{{ route('canteens.select-relocation') }}" method="POST">
    @csrf

    <input type="hidden" name="canteen_id" value="{{ $canteen->id }}">

    <button type="submit" class="btn btn-sm btn-primary">
        <i class="fas fa-map-marker-alt me-1"></i>
        Pilih
    </button>
</form>
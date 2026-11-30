@extends('layouts.dashboard')

@section('page-title', 'Gedung/Lahan Nonaktif')
@section('page-description', 'Daftar gedung dan lantai yang berstatus nonaktif.')

@section('page-actions')
    <a href="{{ route('buildings.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Master Gedung
    </a>
@endsection

@section('dashboard-content')
    {{-- Modal Edit Lantai Nonaktif --}}
    @foreach ($floors as $floor)
        <div class="modal fade" id="editFloorModal-{{ $floor->id }}" tabindex="-1"
            aria-labelledby="editFloorModalLabel-{{ $floor->id }}" aria-hidden="true">

            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('buildings.floors.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <input type="hidden" name="floor_id" value="{{ $floor->id }}">

                        <div class="modal-header">
                            <h5 class="modal-title" id="editFloorModalLabel-{{ $floor->id }}">
                                Edit Lantai
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Gedung</label>
                                <input type="text" class="form-control"
                                    value="{{ $floor->building?->name ?? '-' }}" disabled>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Kode Lantai</label>
                                <input type="text" class="form-control"
                                    value="{{ $floor->code }}" disabled>
                            </div>

                            <div class="mb-3">
                                <label for="floor_name_{{ $floor->id }}" class="form-label">
                                    Nama Lantai <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control"
                                    id="floor_name_{{ $floor->id }}" name="name"
                                    value="{{ $floor->name }}" maxlength="255" required>
                            </div>

                            <div class="mb-3">
                                <label for="floor_description_{{ $floor->id }}" class="form-label">
                                    Deskripsi
                                </label>
                                <textarea class="form-control"
                                    id="floor_description_{{ $floor->id }}"
                                    name="description" rows="3">{{ $floor->description }}</textarea>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary"
                                data-bs-dismiss="modal">
                                Batal
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    {{-- Tabel Gedung Nonaktif --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="mb-1">
                <i class="fas fa-building me-2 text-primary"></i>
                Data Gedung Nonaktif
            </h5>
            <small class="text-muted">
                Daftar gedung yang sedang berstatus nonaktif.
            </small>
        </div>

        <div class="card-body">
            <div class="table-responsive" id="buildingsInactiveTableContainer">
                {!! $dataTable->table([
                    'class' => 'table table-hover align-middle mb-0',
                ]) !!}
            </div>
        </div>
    </div>

    {{-- Tabel Lantai Nonaktif --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="mb-1">
                <i class="fas fa-layer-group me-2 text-success"></i>
                Data Lantai
            </h5>
            <small class="text-muted">
                Daftar seluruh lantai yang dimiliki gedung nonaktif.
            </small>
        </div>

        <div class="card-body">
            <div class="table-responsive" id="floorsInactiveTableContainer">
                {!! $floorsDataTable->table([
                    'class' => 'table table-hover align-middle mb-0',
                ]) !!}
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    @vite('resources/js/pages/buildings/buildings.js')
    @vite('resources/js/pages/buildings/floors.js')

    {!! $dataTable->scripts() !!}
    {!! $floorsDataTable->scripts() !!}
@endpush
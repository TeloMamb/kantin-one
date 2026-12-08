
@extends('layouts.dashboard')

@section('page-title', 'Pemulihan Kantin')
@section('page-description', 'Pulihkan atau hapus permanen data kantin dari Recycle Bin.')

@section('page-actions')
    <a href="{{ route('canteens.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Kembali ke Master Kantin
    </a>
@endsection

@section('dashboard-content')

    {{-- Filter Restore Kantin --}}
    <div id="restoreCanteenFilters"
        class="d-flex flex-wrap align-items-center gap-2">

        <select id="restoreCanteenLocation"
            class="form-select form-select-sm"
            style="width: 180px;">
            <option value="">Semua Lokasi</option>

            @foreach ($buildings as $building)
                <option value="{{ $building->id }}">
                    {{ $building->name }}
                </option>
            @endforeach
        </select>

        <button type="button"
            id="resetRestoreCanteenFilters"
            class="btn btn-outline-secondary btn-sm">
            <i class="fa-solid fa-rotate-left me-1"></i>
            Reset
        </button>

    </div>

    {{-- Tabel Restore Kantin --}}
    <div class="table-responsive" id="restoreCanteensTableContainer">
        {!! $dataTable->table([
            'class' => 'table table-hover align-middle mb-0',
        ]) !!}
    </div>

    <div class="alert alert-warning mt-3 mb-0">
        <i class="fas fa-exclamation-triangle me-2"></i>
        Halaman ini khusus Super Admin. Penghapusan permanen tidak dapat dibatalkan.
    </div>

@endsection

@push('scripts')
    @vite('resources/js/pages/canteens/restore.js')
    {!! $dataTable->scripts() !!}
@endpush

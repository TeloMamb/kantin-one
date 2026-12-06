
@extends('layouts.dashboard')

@section('page-title', 'Master Kantin')
@section('page-description', 'Kelola data kantin yang tersedia di Kantin.ONE.')

@section('page-actions')
    <a href="{{ route('canteens.relocation-history') }}"
        class="btn btn-outline-info">
        <i class="fas fa-history me-1"></i> Riwayat Relokasi
    </a>

    <a href="{{ route('canteens.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i> Tambah Kantin
    </a>

    <a href="{{ route('canteens.relocation.index') }}"
        class="btn btn-outline-primary">
        <i class="fas fa-map-marker-alt me-1"></i> Relokasi Kantin
    </a>
@endsection

@section('dashboard-content')

    {{-- Filter Master Kantin --}}
    <div id="canteenFilters" class="d-flex flex-wrap align-items-center gap-2">

        {{-- Filter Lokasi --}}
        <select id="canteenLocation"
            class="form-select form-select-sm"
            style="width: 180px;">
            <option value="">Semua Lokasi</option>

            @foreach ($buildings as $building)
                <option value="{{ $building->id }}">
                    {{ $building->name }}
                </option>
            @endforeach
        </select>

        {{-- Filter Status --}}
        <select id="canteenStatus"
            class="form-select form-select-sm"
            style="width: 145px;">
            <option value="">Semua Status</option>
            <option value="1">Aktif</option>
            <option value="0">Nonaktif</option>
        </select>

        {{-- Reset Filter --}}
        <button type="button"
            id="resetCanteenFilters"
            class="btn btn-outline-secondary btn-sm">
            <i class="fa-solid fa-rotate-left me-1"></i>
            Reset
        </button>

    </div>

    {{-- Tabel Kantin --}}
    <div class="table-responsive" id="canteensTableContainer">
        {!! $dataTable->table([
            'class' => 'table table-hover align-middle mb-0',
        ]) !!}
    </div>

    {{-- Informasi Kantin Nonaktif --}}
    <div class="alert alert-info mt-3 mb-0">
        <i class="fas fa-info-circle me-2"></i>
        Data kantin yang berstatus nonaktif tetap ditampilkan, tetapi tidak dapat
        dikelola melalui halaman ini. Jika ingin mengaktifkan kembali data kantin
        tersebut, silakan menuju halaman <strong>Kantin Nonaktif</strong>.
    </div>

@endsection

@push('scripts')
    @vite('resources/js/pages/canteens/canteens.js')
    {!! $dataTable->scripts() !!}
@endpush

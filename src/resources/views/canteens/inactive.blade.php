
@extends('layouts.dashboard')

@section('page-title', 'Kantin Nonaktif')
@section('page-description', 'Kelola kantin yang sudah dinonaktifkan.')

@section('page-actions')
    <a href="{{ route('canteens.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Kembali ke Master Kantin
    </a>
@endsection

@section('dashboard-content')

    {{-- Filter Kantin Nonaktif --}}
    <div id="inactiveCanteenFilters"
        class="d-flex flex-wrap align-items-center gap-2">

        <select id="inactiveCanteenLocation"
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
            id="resetInactiveCanteenFilters"
            class="btn btn-outline-secondary btn-sm">
            <i class="fa-solid fa-rotate-left me-1"></i>
            Reset
        </button>

    </div>

    {{-- Tabel Kantin Nonaktif --}}
    <div class="table-responsive" id="inactiveCanteensTableContainer">
        {!! $dataTable->table([
            'class' => 'table table-hover align-middle mb-0',
        ]) !!}
    </div>

    <div class="alert alert-info mt-3 mb-0">
        <i class="fas fa-info-circle me-2"></i>
        Kantin yang berada di halaman ini sudah dinonaktifkan.
        Anda dapat mengaktifkannya kembali atau menghapusnya ke Recycle Bin.
    </div>

@endsection

@push('scripts')
    @vite('resources/js/pages/canteens/inactive.js')
    {!! $dataTable->scripts() !!}
@endpush

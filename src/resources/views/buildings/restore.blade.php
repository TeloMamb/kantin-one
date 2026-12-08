@extends('layouts.dashboard')

@section('page-title', 'Pemulihan Gedung/Lahan')
@section('page-description', 'Kelola dan pulihkan data gedung atau lahan yang telah dihapus.')

@section('page-actions')
    <a href="{{ route('buildings.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Master Gedung
    </a>
@endsection

@section('dashboard-content')

    {{-- Tabel Gedung yang Dihapus --}}
    <div class="table-responsive" id="buildingsRestoreTableContainer">
        {!! $dataTable->table([
            'class' => 'table table-hover align-middle mb-0',
        ]) !!}
    </div>

    {{-- Tabel Lantai yang Dihapus --}}
    <div class="mt-4">
        <h5 class="mb-3">
            <i class="fas fa-layer-group me-2"></i>Data Lantai yang Dihapus
        </h5>

        <div class="table-responsive" id="floorsRestoreTableContainer">
            {!! $floorsDataTable->table([
                'class' => 'table table-hover align-middle mb-0',
            ]) !!}
        </div>
    </div>

@endsection

@push('scripts')
    @vite('resources/js/pages/buildings/buildings.js')
    @vite('resources/js/pages/buildings/floors.js')
    {!! $dataTable->scripts() !!}
    {!! $floorsDataTable->scripts() !!}
@endpush
@extends('layouts.dashboard')

@section('page-title', 'Master Kantin')
@section('page-description', 'Kelola data kantin yang tersedia di Kantin.ONE.')

@section('page-actions')
    <a href="{{ route('canteens.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i> Tambah Kantin
    </a>
@endsection

@section('dashboard-content')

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

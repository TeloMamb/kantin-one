@extends('layouts.dashboard')

@section('page-title', 'Pemulihan Kantin')
@section('page-description', 'Pulihkan atau hapus permanen data kantin dari Recycle Bin.')

@section('page-actions')
    <a href="{{ route('canteens.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Kembali ke Master Kantin
    </a>
@endsection

@section('dashboard-content')

    <div class="table-responsive">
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

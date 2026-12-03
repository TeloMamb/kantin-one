
@extends('layouts.dashboard')

@section('page-title', 'Kantin Nonaktif')
@section('page-description', 'Kelola kantin yang sudah dinonaktifkan.')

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

    <div class="alert alert-info mt-3 mb-0">
        <i class="fas fa-info-circle me-2"></i>
        Kantin yang berada di halaman ini sudah dinonaktifkan.
        Anda dapat mengaktifkannya kembali atau menghapusnya ke Recycle Bin.
    </div>

@endsection

@push('scripts')
    {!! $dataTable->scripts() !!}
@endpush

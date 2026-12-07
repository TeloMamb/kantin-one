
@extends('layouts.dashboard')

@section('page-title', 'Meja Nonaktif')
@section('page-description', 'Daftar meja yang berstatus nonaktif.')

@section('page-actions')
    <a href="{{ route('tables.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Master Meja
    </a>
@endsection

@section('dashboard-content')
    {{-- Tabel Meja Nonaktif --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="mb-1">
                <i class="fas fa-chair me-2 text-secondary"></i>
                Data Meja Nonaktif
            </h5>
            <small class="text-muted">
                Daftar meja yang sedang berstatus nonaktif.
            </small>
        </div>

        <div class="card-body">
            <div class="table-responsive" id="tablesInactiveTableContainer">
                {!! $dataTable->table([
                    'class' => 'table table-hover align-middle mb-0',
                ]) !!}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {!! $dataTable->scripts() !!}
@endpush

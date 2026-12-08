
@extends('layouts.dashboard')

@section('page-title', 'Riwayat Relokasi Kantin')
@section('page-description', 'Daftar riwayat perpindahan lokasi seluruh kantin.')

@section('page-actions')
    <a href="{{ route('canteens.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
@endsection

@section('dashboard-content')

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-1">Riwayat Relokasi Kantin</h5>
        <small class="text-muted">
            Informasi lokasi lama, lokasi baru, dan Admin yang melakukan relokasi.
        </small>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            {{ $dataTable->table([
                'class' => 'table table-hover align-middle w-100',
            ]) }}
        </div>
    </div>
</div>

@endsection

@push('scripts')
    {{ $dataTable->scripts(attributes: ['type' => 'module']) }}
@endpush

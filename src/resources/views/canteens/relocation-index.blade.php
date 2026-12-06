@extends('layouts.dashboard')

@section('page-title', 'Relokasi Kantin')
@section('page-description', 'Pilih kantin yang ingin dipindahkan ke lokasi lain.')

@section('page-actions')
    <a href="{{ route('canteens.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
@endsection

@section('dashboard-content')

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-1">Pilih Kantin</h5>
        <small class="text-muted">
            Pilih kantin aktif yang ingin direlokasi.
        </small>
    </div>

    <div class="card-body">
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-1"></i>
            Pilih salah satu kantin untuk melanjutkan proses relokasi.
        </div>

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
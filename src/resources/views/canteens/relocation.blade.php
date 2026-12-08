
@extends('layouts.dashboard')

@section('page-title', 'Relokasi Kantin')
@section('page-description', 'Pindahkan lokasi kantin ke Gedung dan Lantai yang baru.')

@section('page-actions')
    <a href="{{ route('canteens.relocation.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Kantin
    </a>
@endsection

@section('dashboard-content')

<div class="row">
    <div class="col-xl-9 col-lg-10">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-1">Form Relokasi Kantin</h5>
                <small class="text-muted">
                    Tentukan lokasi baru untuk kantin berikut.
                </small>
            </div>

            <div class="card-body">
                <form action="{{ route('canteens.update-relocation') }}"
                      method="POST"
                      id="canteenRelocationForm">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Kode Kantin</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $canteen->code }}"
                                   disabled>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nama Kantin</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $canteen->name }}"
                                   disabled>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Lokasi Saat Ini</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $canteen->building
                                       ? $canteen->building->name . ($canteen->floor ? ' - ' . $canteen->floor->name : '')
                                       : 'Belum memiliki lokasi' }}"
                                   disabled>
                        </div>
                    </div>

                    <hr class="my-4">

                    <h6 class="mb-3">Lokasi Tujuan</h6>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="building_id" class="form-label">
                                Gedung Tujuan <span class="text-danger">*</span>
                            </label>

                            <select name="building_id"
                                    id="building_id"
                                    class="form-select @error('building_id') is-invalid @enderror"
                                    required>
                                <option value="">-- Pilih Gedung --</option>

                                @foreach ($buildings as $building)
                                    <option value="{{ $building->id }}"
                                        @selected(old('building_id') == $building->id)>
                                        {{ $building->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('building_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="floor_id" class="form-label">
                                Lantai Tujuan <span class="text-danger">*</span>
                            </label>

                            <select name="floor_id"
                                    id="floor_id"
                                    class="form-select @error('floor_id') is-invalid @enderror"
                                    @disabled(!old('building_id'))
                                    required>
                                <option value="">-- Pilih Lantai --</option>

                                @foreach ($floors as $floor)
                                    <option value="{{ $floor->id }}"
                                            data-building-id="{{ $floor->building_id }}"
                                            @selected(old('floor_id') == $floor->id)>
                                        {{ $floor->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('floor_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <small class="text-muted">
                                Pilih Gedung dan Lantai aktif sebagai lokasi baru kantin.
                                Kode dan identitas kantin tidak akan berubah.
                            </small>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('canteens.show') }}" class="btn btn-light">
                            Batal
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-map-marker-alt me-1"></i>
                            Simpan Relokasi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
    @vite('resources/js/pages/canteens/location.js')
@endpush

@extends('layouts.app')

@section('title', 'Edit Presensi')

@section('content')

@php
    $siswa = $presensi->siswa;
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h3 class="fw-bold mb-1">

            <i class="fa-solid fa-pen-to-square text-warning"></i>

            Edit Presensi

        </h3>

        <small class="text-muted">

            Perbarui status presensi siswa

        </small>

    </div>

    <a href="{{ route('presensi.index') }}" class="btn btn-secondary">

        <i class="fa-solid fa-arrow-left"></i>

        Kembali

    </a>

</div>

<div class="card border-0 shadow-sm">

    <div class="card-body">

        <form action="{{ route('presensi.update',$presensi) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">Nama Siswa</label>

                    <input type="text"
                           class="form-control"
                           value="{{ $siswa?->nama ?? '-' }}"
                           readonly>

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">Kelas</label>

                    <input type="text"
                           class="form-control"
                           value="{{ $siswa?->kelas?->nama_lengkap ?? '-' }}"
                           readonly>

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">Guru</label>

                    <input type="text"
                           class="form-control"
                           value="{{ $presensi->guru?->nama ?? '-' }}"
                           readonly>

                </div>

                <div class="col-md-3 mb-3">

                    <label class="form-label">Tanggal</label>

                    <input type="text"
                           class="form-control"
                           value="{{ $presensi->tanggal ? \Carbon\Carbon::parse($presensi->tanggal)->format('d-m-Y') : '-' }}"
                           readonly>

                </div>

                <div class="col-md-3 mb-3">

                    <label class="form-label">Jam Scan</label>

                    <input type="text"
                           class="form-control"
                           value="{{ substr($presensi->jam_scan ?? '',0,5) ?: '-' }}"
                           readonly>

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">Status</label>

                    <select
                        name="status"
                        class="form-select @error('status') is-invalid @enderror"
                        required>

                        <option value="Hadir" {{ old('status', $presensi->status)=='Hadir' ? 'selected' : '' }}>
                            Hadir
                        </option>

                        <option value="Terlambat" {{ old('status', $presensi->status)=='Terlambat' ? 'selected' : '' }}>
                            Terlambat
                        </option>

                        <option value="Sakit" {{ old('status', $presensi->status)=='Sakit' ? 'selected' : '' }}>
                            Sakit
                        </option>

                        <option value="Izin" {{ old('status', $presensi->status)=='Izin' ? 'selected' : '' }}>
                            Izin
                        </option>

                        <option value="Alpha" {{ old('status', $presensi->status)=='Alpha' ? 'selected' : '' }}>
                            Alpha
                        </option>

                    </select>

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">Metode</label>

                    <select
                        name="metode"
                        class="form-select @error('metode') is-invalid @enderror">

                        @error('metode')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                        <option value="Barcode" {{ old('metode', $presensi->metode)=='Barcode' ? 'selected' : '' }}>
                            Barcode
                        </option>

                        <option value="QR" {{ old('metode', $presensi->metode)=='QR' ? 'selected' : '' }}>
                            QR
                        </option>

                        <option value="RFID" {{ old('metode', $presensi->metode)=='RFID' ? 'selected' : '' }}>
                            RFID
                        </option>

                        <option value="Fingerprint" {{ old('metode', $presensi->metode)=='Fingerprint' ? 'selected' : '' }}>
                            Fingerprint
                        </option>

                        <option value="FaceID" {{ old('metode', $presensi->metode)=='FaceID' ? 'selected' : '' }}>
                            Face ID
                        </option>

                        <option value="Manual" {{ old('metode', $presensi->metode)=='Manual' ? 'selected' : '' }}>
                            Manual
                        </option>

                    </select>

                </div>

                <div class="col-12 mb-3">

                    <label class="form-label">Keterangan</label>

                    <textarea
                        name="keterangan"
                        rows="4"
                        class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan', $presensi->keterangan) }}</textarea>

                    @error('keterangan')

                        <div class="invalid-feedback">

                            {{ $message }}

                        </div>

                    @enderror

                </div>

                <div class="col-12">

                    <button class="btn btn-success">

                        <i class="fa-solid fa-floppy-disk"></i>

                        Simpan Perubahan

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

@endsection
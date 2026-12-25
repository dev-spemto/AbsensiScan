@extends('layouts.app')

@section('title', 'Cetak Kartu Pelajar')

@push('styles')
<style>

/* =========================================================
   TOOLBAR
========================================================= */

.kartu-toolbar {
    margin-bottom: 25px;
}


/* =========================================================
   KERTAS A4
========================================================= */

.kartu-sheet {
    width: 190mm;
    min-height: 277mm;
    margin: 0 auto 10mm;
}


/* =========================================================
   GRID KARTU (3 KOLOM x 3 BARIS = 9 KARTU VERTIKAL / A4)
========================================================= */

.kartu-grid {
    display: grid;
    grid-template-columns: repeat(3, 54mm);
    grid-template-rows: repeat(3, 85.6mm);

    column-gap: 6mm;
    row-gap: 6mm;

    justify-content: center;
}


/* =========================================================
   KARTU VERTIKAL (STANDAR LANYARD CR80: 54mm x 85.6mm)
========================================================= */

.kartu {
    position: relative;

    width: 54mm;
    height: 85.6mm;

    padding: 3.5mm 3mm 2.5mm;
    box-sizing: border-box;
    overflow: hidden;

    background: #ffffff;

    border: 0.3mm solid #999;
    border-radius: 3mm;

    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;

    break-inside: avoid;
    page-break-inside: avoid;
}


/* =========================================================
   HEADER KARTU
========================================================= */

.kartu-header {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 1mm;
    width: 100%;
    margin-bottom: 2.5mm;
}

.kartu-logo {
    font-size: 5mm;
    line-height: 1;
    color: #adb5bd;
}

.kartu-sekolah {
    font-size: 2.7mm;
    font-weight: 800;
    line-height: 1.15;
    color: #172033;
}

.kartu-judul {
    font-size: 2.2mm;
    font-weight: 700;
    color: #198754;
    letter-spacing: 0.2mm;
}


/* =========================================================
   FOTO (DI TENGAH)
========================================================= */

.kartu-foto-wrapper {
    margin-bottom: 2.5mm;
}

.kartu-foto {
    width: 22mm;
    height: 22mm;

    object-fit: cover;

    border-radius: 50%;
    border: 0.4mm solid #198754;
}

.kartu-foto-default {
    width: 22mm;
    height: 22mm;

    border-radius: 50%;
    background: #e9ecef;

    display: flex;
    align-items: center;
    justify-content: center;

    color: #198754;
    font-size: 9mm;
    border: 0.4mm solid #198754;
}


/* =========================================================
   DATA SISWA
========================================================= */

.kartu-data {
    width: 100%;
    margin-bottom: auto;
    padding: 0 1mm;
    box-sizing: border-box;
}

.kartu-nama {
    font-size: 2.9mm;
    font-weight: 800;
    line-height: 1.15;
    color: #172033;
    margin-bottom: 1.2mm;

    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.kartu-meta {
    font-size: 2.2mm;
    color: #495057;
    line-height: 1.3;
}

.kartu-meta strong {
    color: #172033;
}


/* =========================================================
   QR CODE (PROPORSIONAL & TIDAK TERPOTONG)
========================================================= */

.kartu-barcode {
    width: 24mm;
    height: 24mm;
    margin: 1.5mm auto 1mm;
    padding: 1mm;
    background: #ffffff;
    box-sizing: border-box;
    display: flex;
    align-items: center;
    justify-content: center;
}

.kartu-barcode img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: contain;
}


/* =========================================================
   FOOTER
========================================================= */

.kartu-footer {
    font-size: 1.7mm;
    color: #6c757d;
    width: 100%;
    margin-top: 0.5mm;
}


/* =========================================================
   PRINT
========================================================= */

@media print {

    @page {
        size: A4 portrait;
        margin: 10mm;
    }

    html,
    body {
        margin: 0 !important;
        padding: 0 !important;
        background: #fff !important;
    }

    .sidebar,
    .topbar,
    .no-print {
        display: none !important;
    }

    .content,
    .page {
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .kartu-sheet {
        width: 190mm;
        height: 277mm;
        min-height: 277mm;
        margin: 0;
        padding: 0;
        page-break-after: always;
        break-after: page;
    }

    .kartu-sheet:last-child {
        page-break-after: auto;
        break-after: auto;
    }

    .kartu-grid {
        display: grid;
        grid-template-columns: repeat(3, 54mm);
        grid-template-rows: repeat(3, 85.6mm);
        column-gap: 6mm;
        row-gap: 6mm;
        justify-content: center;
    }

    .kartu {
        width: 54mm;
        height: 85.6mm;
        box-sizing: border-box;
        box-shadow: none;
        border: 0.3mm solid #999;
        border-radius: 3mm;
        break-inside: avoid;
        page-break-inside: avoid;
    }

    .kartu-barcode {
        display: flex !important;
    }

    .kartu-barcode img {
        display: block !important;
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .kartu,
    .kartu-header,
    .kartu-foto-wrapper,
    .kartu-data,
    .kartu-barcode,
    .kartu-footer {
        break-inside: avoid;
        page-break-inside: avoid;
    }

}
</style>
@endpush


@section('content')

<div class="kartu-toolbar no-print">

    <div class="d-flex justify-content-between align-items-center">

        <div>
            <h3 class="fw-bold mb-1">
                <i class="fa-solid fa-id-card text-success"></i>
                Cetak Kartu Pelajar
            </h3>
            <small class="text-muted">
                {{ $siswas->count() }} siswa aktif • Ukuran Vertikal Lanyard (54 × 85.6 mm)
            </small>
        </div>

        <div>
            <a href="{{ route('siswa.index') }}" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali
            </a>

            <button onclick="window.print()" class="btn btn-dark">
                <i class="fa-solid fa-print"></i>
                Cetak Semua
            </button>
        </div>

    </div>

</div>

@forelse($siswas->chunk(9) as $kelompok)

    <div class="kartu-sheet">

        <div class="kartu-grid">

            @foreach($kelompok as $siswa)

                @php
                    $namaSiswa = $siswa->nama ?? '-';
                    $nisSiswa = $siswa->nis ?? '-';
                    $nisnSiswa = $siswa->nisn ?? '-';
                    $namaKelas = $siswa->kelas?->nama_lengkap ?? '-';
                @endphp

                <div class="kartu">

                    {{-- HEADER --}}
                    <div class="kartu-header">
                        <div class="kartu-logo">
                            <i class="fa-solid fa-school"></i>
                        </div>
                        <div class="kartu-sekolah">
                            SMP MUHAMMADIYAH TONJONG
                        </div>
                        <div class="kartu-judul">
                            KARTU PELAJAR
                        </div>
                    </div>

                    {{-- FOTO --}}
                    <div class="kartu-foto-wrapper">
                        @if($siswa->foto)
                            <img
                                src="{{ asset('storage/'.$siswa->foto) }}"
                                class="kartu-foto"
                                alt="{{ $namaSiswa }}">
                        @else
                            <div class="kartu-foto-default">
                                <i class="fa-solid fa-user"></i>
                            </div>
                        @endif
                    </div>

                    {{-- DATA SISWA --}}
                    <div class="kartu-data">
                        <div class="kartu-nama">
                            {{ $namaSiswa }}
                        </div>
                        <div class="kartu-meta">
                            <div>NIS: <strong>{{ $nisSiswa }}</strong> • Kelas: <strong>{{ $namaKelas }}</strong></div>
                            <div>NISN: <strong>{{ $nisnSiswa }}</strong></div>
                        </div>
                    </div>

                    {{-- QR CODE --}}
                    <div class="kartu-barcode">
                        @if($siswa->nisn)
                            <img
                                src="{{ asset('storage/barcodes/siswa/' . $siswa->nisn . '.png') }}"
                                alt="QR Code {{ $nisnSiswa }}">
                        @endif
                    </div>

                    {{-- FOOTER --}}
                    <div class="kartu-footer">
                        Berlaku selama menjadi siswa
                    </div>

                </div>

            @endforeach

        </div>

    </div>

@empty

    <div class="alert alert-warning">
        Belum ada siswa aktif untuk dicetak.
    </div>

@endforelse

@endsection
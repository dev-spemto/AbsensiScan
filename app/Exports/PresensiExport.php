<?php

namespace App\Exports;

use App\Models\Presensi;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PresensiExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    protected $tanggal;
    protected $kelas;
    protected $guru;
    protected $status;

    public function __construct(
        $tanggal = null,
        $kelas = null,
        $guru = null,
        $status = null
    ) {
        $this->tanggal = $tanggal;
        $this->kelas = $kelas;
        $this->guru = $guru;
        $this->status = $status;
    }

    /**
     * Data yang diexport.
     */
    public function collection(): Collection
    {
        $query = Presensi::with([
            'siswa.kelas',
            'guru',
            'scanner',
            'tahunAjaran',
        ]);

        if ($this->tanggal) {
            $query->whereDate('tanggal', $this->tanggal);
        }

        if ($this->kelas) {
            $query->whereHas('siswa', function ($q) {
                $q->where('kelas_id', $this->kelas);
            });
        }

        if ($this->guru) {
            $query->where('guru_id', $this->guru);
        }

        if ($this->status) {
            $query->where('status', $this->status);
        }

        $rows = $query
            ->orderBy('tanggal')
            ->orderBy('jam_scan')
            ->get()
            ->values();

        return $rows->map(function ($presensi, $index) {
            $tanggalFmt = $presensi->tanggal
                ? Carbon::parse($presensi->tanggal)->format('d-m-Y')
                : '-';

            $jamFmt = $presensi->jam_scan
                ? (substr((string) $presensi->jam_scan, 0, 5) ?: '-')
                : '-';

            $petugasScan = data_get($presensi, 'scanner.nama')
                ?? data_get($presensi, 'scanner.name')
                ?? data_get($presensi, 'guru.nama')
                ?? '-';

            return [
                $index + 1,
                $tanggalFmt,
                $jamFmt,
                data_get($presensi, 'siswa.nama') ?? '-',
                data_get($presensi, 'siswa.kelas.nama_lengkap') ?? '-',
                $presensi->status ?? '-',
                $petugasScan,
                $presensi->metode ?? '-',
            ];
        });
    }

    /**
     * Judul kolom.
     */
    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Jam',
            'Nama',
            'Kelas',
            'Status',
            'Petugas Scan',
            'Metode',
        ];
    }
}
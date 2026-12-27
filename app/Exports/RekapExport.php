<?php

namespace App\Exports;

use App\Models\Presensi;
use App\Models\User;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RekapExport implements FromCollection, WithHeadings
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $query = Presensi::with([
            'siswa.kelas',
            'guru',
            'scanner',
            'tahunAjaran',
        ]);

        if ($this->request->filled('tanggal')) {
            $query->whereDate('tanggal', $this->request->tanggal);
        }

        if ($this->request->filled('bulan')) {
            $query->whereMonth('tanggal', $this->request->bulan);
        }

        if ($this->request->filled('kelas')) {
            $query->whereHas('siswa', function ($q) {
                $q->where('kelas_id', $this->request->kelas);
            });
        }

        if ($this->request->filled('scanner')) {
            $scannerId = $this->request->input('scanner');
            $scannerUser = User::find($scannerId);
            $scannerNama = $scannerUser?->nama ?? $scannerUser?->name;

            $query->where(function ($q) use ($scannerId, $scannerNama) {
                $q->where('scanner_id', $scannerId);

                if ($scannerNama) {
                    $q->orWhereHas('guru', function ($guruQuery) use ($scannerNama) {
                        $guruQuery->where('nama', $scannerNama);
                    });
                }
            });
        } elseif ($this->request->filled('guru')) {
            $query->where('guru_id', $this->request->guru);
        }

        if ($this->request->filled('scan_by')) {
            $query->where('scan_by', $this->request->scan_by);
        }

        if ($this->request->filled('status')) {
            $query->where('status', $this->request->status);
        }

        if ($this->request->filled('metode')) {
            $query->where('metode', $this->request->metode);
        }

        if ($this->request->filled('tahun_ajaran')) {
            $query->where('tahun_ajaran_id', $this->request->tahun_ajaran);
        }

        $rows = $query
            ->latest('tanggal')
            ->latest('jam_scan')
            ->get()
            ->values();

        return $rows->map(function ($item, $index) {
            $tanggalFmt = $item->tanggal
                ? Carbon::parse($item->tanggal)->format('d-m-Y')
                : '-';

            $jamFmt = $item->jam_scan
                ? (substr((string) $item->jam_scan, 0, 5) ?: '-')
                : '-';

            $petugasScan = data_get($item, 'scanner.nama')
                ?? data_get($item, 'scanner.name')
                ?? data_get($item, 'guru.nama')
                ?? '-';

            return [
                $index + 1,
                $tanggalFmt,
                $jamFmt,
                data_get($item, 'siswa.nama') ?? '-',
                data_get($item, 'siswa.kelas.nama_lengkap') ?? '-',
                $item->status ?? '-',
                $petugasScan,
                $item->metode ?? '-',
            ];
        });
    }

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
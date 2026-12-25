<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Presensi;
use App\Models\TahunAjaran;
use App\Models\Pengaturan;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class MobileSyncController extends Controller
{
    /**
     * Endpoint 1: Ambil Master Data Siswa & Pengaturan untuk disimpan di HP (SQLite)
     */
    public function getMasterData()
    {
        try {
            $siswas = Siswa::select('id', 'nis', 'nisn', 'barcode', 'nama', 'kelas_id', 'aktif')
                ->where('aktif', true)
                ->with('kelas:id,tingkat,nama_kelas')
                ->get();

            $pengaturan = Pengaturan::first();
            $tahunAjaran = TahunAjaran::where('aktif', true)->first();

            return response()->json([
                'success' => true,
                'message' => 'Master data berhasil dimuat',
                'data' => [
                    'tahun_ajaran_id' => $tahunAjaran?->id,
                    'jam_masuk'       => $pengaturan?->jam_masuk ?? '07:00:00',
                    'batas_terlambat' => $pengaturan?->batas_terlambat ?? '07:15:00',
                    'siswas'          => $siswas
                ]
            ], 200);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat master data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Endpoint 2: Menerima Bulk Data Presensi Offline dari HP Flutter
     */
    public function syncPresensi(Request $request)
    {
        $request->validate([
            'presensis' => 'required|array',
            'presensis.*.nisn' => 'required|string',
            'presensis.*.tanggal' => 'required|date',
            'presensis.*.jam_scan' => 'required',
            'presensis.*.device_name' => 'nullable|string'
        ]);

        $tahunAjaran = TahunAjaran::where('aktif', true)->first();
        if (!$tahunAjaran) {
            return response()->json([
                'success' => false,
                'message' => 'Tahun Ajaran aktif belum diatur di server.'
            ], 400);
        }

        $pengaturan = Pengaturan::first();
        $batasTerlambat = $pengaturan?->batas_terlambat ?? '07:15:00';
        
        // Ambil guru default jika scan dilakukan oleh pengurus kelas/user non-guru
        $defaultGuru = Guru::where('aktif', true)->first();

        $syncedCount = 0;
        $failedLogs = [];

        DB::beginTransaction();
        try {
            $user = auth()->user();
            $guruId = ($user && $user->isGuru() && $user->guru) ? $user->guru->id : $defaultGuru?->id;

            foreach ($request->presensis as $item) {
                $siswa = Siswa::where('nisn', $item['nisn'])
                    ->orWhere('barcode', $item['nisn'])
                    ->first();

                if (!$siswa) {
                    $failedLogs[] = [
                        'nisn' => $item['nisn'],
                        'reason' => 'Siswa tidak ditemukan'
                    ];
                    continue;
                }

                $jamScan = $item['jam_scan'];
                $status = ($jamScan <= $batasTerlambat) ? 'Hadir' : 'Terlambat';

                // updateOrCreate mencegah eror Duplicate Entry (unique: siswa_id, tanggal)
                Presensi::updateOrCreate(
                    [
                        'siswa_id' => $siswa->id,
                        'tanggal'  => $item['tanggal'],
                    ],
                    [
                        'guru_id'         => $guruId,
                        'scanner_id'      => auth()->id() ?? 1,
                        'scan_by'         => $user?->role ?? 'admin',
                        'tahun_ajaran_id' => $tahunAjaran->id,
                        'jam_scan'        => $jamScan,
                        'status'          => $status,
                        'metode'          => 'Barcode',
                        'keterangan'      => 'Disinkronkan via Aplikasi Mobile',
                        'device_name'     => $item['device_name'] ?? 'Flutter Android App',
                    ]
                );

                $syncedCount++;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Berhasil menyinkronkan $syncedCount data presensi.",
                'synced_count' => $syncedCount,
                'failed_logs'  => $failedLogs
            ], 200);

        } catch (Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal sinkronisasi: ' . $e->getMessage()
            ], 500);
        }
    }
}
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Pengaturan;
use App\Models\Presensi;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class MobileSyncController extends Controller
{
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
                    'jam_masuk' => $pengaturan?->jam_masuk ?? '07:00:00',
                    'batas_terlambat' => $pengaturan?->batas_terlambat ?? '07:15:00',
                    'siswas' => $siswas,
                ],
            ], 200);
        } catch (Throwable $e) {
            Log::error('MobileSync getMasterData gagal', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat master data.',
            ], 500);
        }
    }

    public function syncPresensi(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak terautentikasi.',
            ], 401);
        }

        $validated = $request->validate([
            'presensis' => 'required|array|min:1|max:500',
            'presensis.*.nisn' => 'required|string|max:50',
            'presensis.*.tanggal' => 'required|date_format:Y-m-d',
            'presensis.*.jam_scan' => 'required|date_format:H:i:s',
            'presensis.*.device_name' => 'nullable|string|max:120',
        ]);

        $tahunAjaran = TahunAjaran::where('aktif', true)->first();
        if (!$tahunAjaran) {
            return response()->json([
                'success' => false,
                'message' => 'Tahun Ajaran aktif belum diatur di server.',
            ], 400);
        }

        $pengaturan = Pengaturan::first();
        $batasTerlambat = $pengaturan?->batas_terlambat ?? '07:15:00';
        $defaultGuru = Guru::where('aktif', true)->first();
        $guruId = (method_exists($user, 'isGuru') && $user->isGuru() && $user->guru)
            ? $user->guru->id
            : $defaultGuru?->id;

        $syncedCount = 0;
        $skippedCount = 0;
        $failedLogs = [];

        DB::beginTransaction();
        try {
            foreach ($validated['presensis'] as $item) {
                $siswa = Siswa::where('nisn', $item['nisn'])
                    ->orWhere('barcode', $item['nisn'])
                    ->first();

                if (!$siswa) {
                    $failedLogs[] = [
                        'nisn' => $item['nisn'],
                        'reason' => 'Siswa tidak ditemukan',
                    ];
                    continue;
                }

                $existing = Presensi::where('siswa_id', $siswa->id)
                    ->where('tanggal', $item['tanggal'])
                    ->first();

                if ($existing && in_array($existing->status, ['Izin', 'Sakit'], true)) {
                    $skippedCount++;
                    continue;
                }

                $jamScan = $item['jam_scan'];
                $status = ($jamScan <= $batasTerlambat) ? 'Hadir' : 'Terlambat';

                Presensi::updateOrCreate(
                    [
                        'siswa_id' => $siswa->id,
                        'tanggal' => $item['tanggal'],
                    ],
                    [
                        'guru_id' => $guruId,
                        'scanner_id' => $user->id,
                        'scan_by' => $user->role ?? 'petugas',
                        'tahun_ajaran_id' => $tahunAjaran->id,
                        'jam_scan' => $jamScan,
                        'status' => $status,
                        'metode' => 'Barcode',
                        'keterangan' => 'Disinkronkan via Aplikasi Mobile',
                        'device_name' => $item['device_name'] ?? 'Flutter Android App',
                    ]
                );

                $syncedCount++;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Berhasil menyinkronkan $syncedCount data presensi.",
                'synced_count' => $syncedCount,
                'skipped_count' => $skippedCount,
                'failed_logs' => $failedLogs,
            ], 200);
        } catch (Throwable $e) {
            DB::rollBack();

            Log::error('MobileSync syncPresensi gagal', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal sinkronisasi presensi.',
            ], 500);
        }
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class MaintenanceController extends Controller
{
    public function bersihkanFileTes()
    {
        $disk = Storage::disk('public');
        $folders = ['barcodes', 'siswa', 'guru', 'izin'];
        $totalHapus = 0;
        $ditemukan = [];

        foreach ($folders as $folder) {
            if ($disk->exists($folder)) {
                $ditemukan[] = $folder;
                $files = $disk->allFiles($folder);
                $totalHapus += count($files);
                $disk->delete($files);

                foreach ($disk->allDirectories($folder) as $subDir) {
                    $disk->deleteDirectory($subDir);
                }
            }
        }

        $infoFolder = empty($ditemukan)
            ? ' (folder barcodes/siswa/guru/izin tidak ditemukan di disk public)'
            : ' dari: ' . implode(', ', $ditemukan);

        return back()->with('success', "Berhasil membersihkan {$totalHapus} file tes{$infoFolder}.");
    }
}
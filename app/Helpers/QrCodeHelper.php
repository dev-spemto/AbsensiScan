<?php

namespace App\Helpers;

use App\Models\Siswa;
use Illuminate\Support\Facades\File;
use Milon\Barcode\DNS2D;

class QrCodeHelper
{
    /**
     * Generate QR Code dari NISN siswa.
     */
    public static function generate(Siswa $siswa): string
    {
        $nisn = trim($siswa->nisn);

        if ($nisn === '') {
            throw new \Exception('NISN siswa tidak tersedia.');
        }

        // Folder penyimpanan
        $folder = public_path('storage/barcodes/siswa');

        if (!File::exists($folder)) {
            File::makeDirectory($folder, 0755, true);
        }

        $filename = $nisn . '.png';
        $path = $folder . DIRECTORY_SEPARATOR . $filename;

        // =========================================================
        // GENERATE QR CODE
        // =========================================================

        $generator = new DNS2D();

        $barcodeBase64 = $generator->getBarcodePNG(
            $nisn,
            'QRCODE',
            8,
            8,
            [0, 0, 0]
        );

        $barcodeData = base64_decode($barcodeBase64);

        $barcodeImage = imagecreatefromstring($barcodeData);

        if (!$barcodeImage) {
            throw new \Exception('Gagal membuat gambar QR Code.');
        }

        $barcodeWidth = imagesx($barcodeImage);
        $barcodeHeight = imagesy($barcodeImage);

        // =========================================================
        // CANVAS PUTIH (QUIET ZONE + RUANG TEKS NISN)
        // =========================================================

        $paddingX = 16;
        $paddingTop = 16;
        $paddingBottom = 32;

        $canvasWidth = $barcodeWidth + ($paddingX * 2);
        $canvasHeight = $barcodeHeight + $paddingTop + $paddingBottom;

        $canvas = imagecreatetruecolor(
            $canvasWidth,
            $canvasHeight
        );

        // Background PUTIH SOLID
        $white = imagecolorallocate(
            $canvas,
            255,
            255,
            255
        );

        imagefill(
            $canvas,
            0,
            0,
            $white
        );

        // =========================================================
        // TEMPEL QR CODE
        // =========================================================

        imagecopy(
            $canvas,
            $barcodeImage,
            $paddingX,
            $paddingTop,
            0,
            0,
            $barcodeWidth,
            $barcodeHeight
        );

        // =========================================================
        // TULIS NISN DI BAWAH QR CODE
        // =========================================================

        $black = imagecolorallocate(
            $canvas,
            0,
            0,
            0
        );

        $font = 4; // Sedikit lebih besar agar pas di bawah QR Code

        $textWidth = imagefontwidth($font) * strlen($nisn);
        $textX = (int) (($canvasWidth - $textWidth) / 2);
        $textY = $paddingTop + $barcodeHeight + 8;

        imagestring(
            $canvas,
            $font,
            $textX,
            $textY,
            $nisn,
            $black
        );

        // =========================================================
        // SIMPAN PNG
        // =========================================================

        imagepng(
            $canvas,
            $path,
            6
        );

        imagedestroy($barcodeImage);
        imagedestroy($canvas);

        return 'storage/barcodes/siswa/' . $filename;
    }
}
<?php

namespace Database\Seeders;

use App\Helpers\QrCodeHelper;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DemoAccountSeeder extends Seeder
{
    public function run(): void
    {
        $kelas = Kelas::first();

        // 1. Siswa Tes (mengikuti field form Tambah Siswa)
        $fotoSiswa = $this->salinFotoTes('foto_siswa.png', 'siswa/tes_siswa.png');
        $siswa = Siswa::updateOrCreate(
            ['nisn' => '1234567890'],
            [
                'nis'           => '1234',
                'barcode'       => '1234567890',
                'nama'          => 'Coba Tes',
                'tempat_lahir'  => 'Brebes',
                'tanggal_lahir' => '2011-01-01',
                'jenis_kelamin' => 'L',
                'alamat'        => 'Tonjong, Brebes',
                'kelas_id'      => $kelas?->id,
                'jabatan'       => null,
                'foto'          => $fotoSiswa,
                'aktif'         => true,
            ]
        );
        QrCodeHelper::generate($siswa);

        // 2. Guru BK (mengikuti relasi User + Guru di GuruController)
        $this->seedGuruAkun(
            nip: 'DEMO-BK-001',
            username: 'bk-spemto',
            passwordAwal: 'bk@1984',
            nama: 'Guru BK Demo',
            email: 'bk.demo@spemto.sch.id',
            noHp: '081200000001',
            sumberTes: 'foto_bk.png',
            tujuanPublic: 'guru/tes_bk.png'
        );

        // 3. Guru Kesiswaan
        $this->seedGuruAkun(
            nip: 'DEMO-KES-001',
            username: 'kesiswaan-spemto',
            passwordAwal: 'kesiswaan@1984',
            nama: 'Kesiswaan Demo',
            email: 'kesiswaan.demo@spemto.sch.id',
            noHp: '081200000002',
            sumberTes: 'foto_kesiswaan.png',
            tujuanPublic: 'guru/tes_kesiswaan.png'
        );
    }

    private function seedGuruAkun(
        string $nip,
        string $username,
        string $passwordAwal,
        string $nama,
        string $email,
        string $noHp,
        string $sumberTes,
        string $tujuanPublic
    ): void {
        $foto = $this->salinFotoTes($sumberTes, $tujuanPublic);

        $user = User::firstOrCreate(
            ['username' => $username],
            [
                'nama'     => $nama,
                'password' => Hash::make($passwordAwal),
                'role'     => 'guru',
                'aktif'    => true,
            ]
        );

        $user->update([
            'nama'  => $nama,
            'role'  => 'guru',
            'aktif' => true,
        ]);

        Guru::updateOrCreate(
            ['nip' => $nip],
            [
                'user_id'       => $user->id,
                'nama'          => $nama,
                'tempat_lahir'  => 'Brebes',
                'tanggal_lahir' => '1990-01-01',
                'jenis_kelamin' => 'L',
                'no_hp'         => $noHp,
                'email'         => $email,
                'alamat'        => 'Tonjong, Brebes',
                'foto'          => $foto,
                'aktif'         => true,
            ]
        );
    }

    private function salinFotoTes(string $sumberTes, string $tujuanPublic): ?string
    {
        $pathSumber = storage_path('app/tes/' . ltrim($sumberTes, '/'));
        if (!is_file($pathSumber)) {
            return null;
        }

        Storage::disk('public')->put($tujuanPublic, file_get_contents($pathSumber));

        return $tujuanPublic;
    }
}
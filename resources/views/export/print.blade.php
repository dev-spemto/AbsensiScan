<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Print Rekap Presensi</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            color: #000;
        }
        h2 {
            text-align: center;
            margin-bottom: 4px;
        }
        p {
            text-align: center;
            margin-top: 0;
            margin-bottom: 18px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th,
        td {
            border: 1px solid #000;
            padding: 6px;
            font-size: 11px;
            vertical-align: top;
        }
        th {
            background: #f1f1f1;
            text-align: center;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <h2>REKAP PRESENSI SISWA</h2>
    <p>SMP Muhammadiyah Tonjong</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Status</th>
                <th>Petugas Scan</th>
                <th>Metode</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($presensis as $index => $presensi)
                @php
                    $petugasScan = data_get($presensi, 'scanner.nama')
                        ?? data_get($presensi, 'scanner.name')
                        ?? data_get($presensi, 'guru.nama')
                        ?? '-';
                    $kelasNama = data_get($presensi, 'siswa.kelas.nama_lengkap') ?? '-';
                    $jamScan = $presensi->jam_scan ? substr((string) $presensi->jam_scan, 0, 5) : '-';
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($presensi->tanggal)->format('d-m-Y') }}</td>
                    <td class="text-center">{{ $jamScan }}</td>
                    <td>{{ data_get($presensi, 'siswa.nama') ?? '-' }}</td>
                    <td>{{ $kelasNama }}</td>
                    <td class="text-center">{{ $presensi->status ?? '-' }}</td>
                    <td>{{ $petugasScan }}</td>
                    <td class="text-center">{{ $presensi->metode ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <script>
        window.onload = function () {
            window.print();
        };
    </script>
</body>
</html>
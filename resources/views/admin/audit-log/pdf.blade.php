<!DOCTYPE html>
<html>

<head>
    <title>Laporan Audit Log Aktivitas</title>
    <style>
        body {
            font-family: "Times New Roman", serif;
            font-size: 11pt;
            line-height: 1.3;
            margin: 0;
            padding: 0.5cm;
        }

        .kop-surat {
            border-bottom: 3px double #000;
            text-align: center;
            padding-bottom: 5px;
            margin-bottom: 20px;
        }

        .instansi h1 {
            font-size: 16pt;
            margin: 0;
            text-transform: uppercase;
        }

        .instansi h2 {
            font-size: 14pt;
            margin: 0;
            font-weight: normal;
            text-transform: uppercase;
        }

        .alamat {
            font-size: 9pt;
            margin: 0;
        }

        .judul {
            text-align: center;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 20px;
            font-size: 13pt;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid black;
            padding: 6px;
            font-size: 9pt;
        }

        th {
            background-color: #f2f2f2;
            text-align: center;
            text-transform: uppercase;
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        .text-uppercase {
            text-transform: uppercase;
        }

        .footer {
            margin-top: 30px;
            float: right;
            width: 250px;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="kop-surat">
        <div class="instansi">
            <h2>PEMERINTAH KOTA BANJARMASIN</h2>
            <h1>DINAS KOMUNIKASI, INFORMATIKA DAN STATISTIK</h1>
            <p class="alamat">Gedung Blok B, Jl. RE Martadinata No.1 Lt. Dasar, Kertak Baru Ilir, Kec. Banjarmasin Tengah</p>
            <p class="alamat">Kota Banjarmasin, Kalimantan Selatan 70111</p>
        </div>
    </div>

    <div class="judul">LAPORAN AUDIT LOG AKTIVITAS SISTEM</div>
    <p style="font-size: 9pt;">Dicetak pada: {{ date('d/m/Y H:i:s') }}</p>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Waktu</th>
                <th width="12%">User</th>
                <th width="10%">Role</th>
                <th width="10%">Aksi</th>
                <th width="12%">Modul</th>
                <th>Deskripsi</th>
                <th width="12%">IP Address</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $index => $log)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $log->user->name ?? 'System' }}</td>
                <td class="text-center text-uppercase">{{ $log->role ?? '-' }}</td>

                {{-- Menggunakan kolom 'action' sesuai database --}}
                <td class="text-center"><strong>{{ strtoupper($log->action) }}</strong></td>

                {{-- Menggunakan kolom 'model' dan dirapikan --}}
                <td class="text-center">
                    {{ class_basename($log->model) }}
                </td>

                <td>{{ $log->description }}</td>
                <td class="text-center">{{ $log->ip_address ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Banjarmasin, {{ date('d F Y') }}</p>
        <p>Administrator Sistem,</p>
        <div style="height: 60px;"></div>
        <p><strong>( ____________________ )</strong></p>
    </div>
</body>

</html>
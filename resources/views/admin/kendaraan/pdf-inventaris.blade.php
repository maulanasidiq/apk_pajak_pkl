<!DOCTYPE html>
<html>

<head>
    <title>Laporan Inventaris</title>
    <style>
        body {
            font-family: "Times New Roman", serif;
            font-size: 11pt;
        }

        .kop {
            border-bottom: 3px double #000;
            text-align: center;
            padding-bottom: 5px;
            margin-bottom: 20px;
        }

        .kop h1 {
            font-size: 16pt;
            margin: 0;
            text-transform: uppercase;
        }

        .kop h2 {
            font-size: 14pt;
            margin: 0;
            text-transform: uppercase;
            font-weight: normal;
        }

        .alamat {
            font-size: 9pt;
            font-style: italic;
            margin: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid black;
            padding: 8px;
            font-size: 10pt;
        }

        th {
            background-color: #f2f2f2;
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
    <div class="kop">
        <h2>PEMERINTAH KOTA BANJARMASIN</h2>
        <h1>DINAS KOMUNIKASI, INFORMATIKA DAN STATISTIK</h1>
        <p class="alamat">Gedung Blok B, Jl. RE Martadinata No.1 Lt. Dasar, Kertak Baru Ilir, Kec. Banjarmasin Tengah</p>
        <p class="alamat">Kota Banjarmasin, Kalimantan Selatan 70111</p>
    </div>
    <h3 style="text-align:center; text-decoration:underline;">LAPORAN INVENTARIS KENDARAAN TERDAFTAR</h3>
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Pemilik</th>
                <th width="15%">No. Polisi</th>
                <th>Nama / Tipe Kendaraan</th>
                <th width="15%">Merk</th>
                <th width="15%">Jenis</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kendaraans as $i => $k)
            <tr>
                <td align="center">{{ $i + 1 }}</td>
                <td>{{ $k->user->name ?? '-' }}</td>
                <td align="center"><b>{{ $k->no_polisi }}</b></td>
                {{-- PERBAIKAN DI SINI: Menggunakan $k->model sesuai kolom database Anda --}}
                <td>{{ $k->model }}</td>
                <td align="center">{{ $k->merk }}</td>
                <td align="center">{{ $k->jenis_kendaraan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="footer">
        <p>Banjarmasin, {{ date('d F Y') }}</p>
        <p>Administrator Aset,</p>
        <div style="height: 60px;"></div>
        <p><strong>( ____________________ )</strong></p>
    </div>
</body>

</html>
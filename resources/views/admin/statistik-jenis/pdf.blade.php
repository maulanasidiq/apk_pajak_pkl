<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Statistik Jenis Kendaraan</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 12pt;
            line-height: 1.5;
            color: #000;
            margin: 0.5cm;
        }

        /* KOP SURAT RESMI */
        .kop-surat {
            border-bottom: 4px double #000;
            padding-bottom: 5px;
            margin-bottom: 20px;
            text-align: center;
        }

        .instansi h2 {
            margin: 0;
            font-size: 14pt;
            font-weight: normal;
            text-transform: uppercase;
        }

        .instansi h1 {
            margin: 0;
            font-size: 16pt;
            font-weight: bold;
            text-transform: uppercase;
        }

        .instansi .alamat {
            margin: 0;
            font-size: 9pt;
            font-style: normal;
            line-height: 1.2;
        }

        .instansi .kontak {
            margin: 0;
            font-size: 9pt;
            font-style: italic;
        }

        /* ISI SURAT */
        .judul-laporan {
            text-align: center;
            text-decoration: underline;
            font-weight: bold;
            margin-bottom: 20px;
            text-transform: uppercase;
            font-size: 12pt;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            border: 1px solid #000;
            padding: 10px;
            background-color: #f2f2f2;
            font-size: 10pt;
            text-transform: uppercase;
        }

        td {
            border: 1px solid #000;
            padding: 8px;
            font-size: 11pt;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        /* TANDA TANGAN */
        .ttd-container {
            margin-top: 40px;
            float: right;
            width: 300px;
            text-align: center;
        }

        .ttd-container p {
            margin: 0;
        }

        .space-ttd {
            height: 75px;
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
            <p class="kontak">Website: diskominfotik.banjarmasin.go.id | Email: kominfo@banjarmasin.go.id</p>
        </div>
    </div>

    <div class="judul-laporan">
        LAPORAN STATISTIK JENIS KENDARAAN BERMOTOR<br>
        TAHUN ANGGARAN {{ date('Y') }}
    </div>

    <p style="text-indent: 0.5in; text-align: justify;">
        Berdasarkan hasil pengolahan data pada Sistem Informasi Pajak Kendaraan Bermotor (SI-PKB), bersama ini disampaikan laporan statistik jumlah populasi kendaraan beserta kontribusi nilai pajak per kategori untuk periode data sampai dengan tanggal <strong>{{ date('d F Y') }}</strong> sebagai berikut:
    </p>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="35%">Kategori Kendaraan</th>
                <th width="20%">Populasi Unit</th>
                <th width="20%">Total Pokok Pajak</th>
                <th width="20%">Total Denda</th>
            </tr>
        </thead>
        <tbody>
            @foreach($statistik as $index => $s)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td style="text-transform: uppercase;">{{ $s->jenis_kendaraan }}</td>
                <td class="text-center">{{ $s->jumlah_unit }} Unit</td>
                <td class="text-right">Rp {{ number_format($s->total_nominal, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($s->total_denda, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="font-weight: bold; background-color: #f9f9f9;">
                <td colspan="2" class="text-center">TOTAL KESELURUHAN</td>
                <td class="text-center">{{ $statistik->sum('jumlah_unit') }} Unit</td>
                <td class="text-right">Rp {{ number_format($statistik->sum('total_nominal'), 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($statistik->sum('total_denda'), 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="ttd-container">
        <p>Banjarmasin, {{ date('d F Y') }}</p>
        <p>Kepala Dinas,</p>
        <div class="space-ttd"></div>
        <p><strong>......................................................</strong></p>
        <p>NIP. ..........................................</p>
    </div>
</body>

</html>
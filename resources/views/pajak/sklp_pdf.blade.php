<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: "Times New Roman", serif;
            font-size: 12pt;
            line-height: 1.5;
            margin: 0;
            padding: 0;
        }

        .kop-surat {
            border-bottom: 3px double #000;
            text-align: center;
            padding-bottom: 5px;
            margin-bottom: 30px;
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
            margin-bottom: 30px;
            font-size: 14pt;
        }

        .tabel-data {
            width: 100%;
            border: none;
            margin-bottom: 20px;
        }

        .tabel-rincian {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .tabel-rincian th,
        .tabel-rincian td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        .footer {
            margin-top: 60px;
            float: right;
            width: 250px;
            text-align: center;
        }

        .ntpd {
            font-family: "Courier New", monospace;
            font-weight: bold;
            color: #444;
        }
    </style>
</head>

<body>
    <div class="kop-surat">
        <div class="instansi">
            <h2>PEMERINTAH KOTA BANJARMASIN</h2>
            <h1>DINAS KOMUNIKASI, INFORMATIKA DAN STATISTIK</h1>
            <p class="alamat">Gedung Blok B, Jl. RE Martadinata No.1 Lt. Dasar, Kertak Baru Ilir, Banjarmasin Tengah</p>
            <p class="alamat">Kota Banjarmasin, Kalimantan Selatan 70111</p>
        </div>
    </div>

    <div class="judul">SURAT KETERANGAN LUNAS PAJAK (SKLP)</div>

    <p>Diberikan kepada kendaraan bermotor dengan identitas sebagai berikut:</p>
    <table class="tabel-data">
        <tr>
            <td width="30%">Nama Pemilik</td>
            <td>: {{ $pajak->kendaraan->user->name }}</td>
        </tr>
        <tr>
            <td>Nomor Polisi</td>
            <td>: <strong>{{ $pajak->kendaraan->no_polisi }}</strong></td>
        </tr>
        <tr>
            <td>Merk / Model</td>
            <td>: {{ $pajak->kendaraan->merk }} / {{ $pajak->kendaraan->model }}</td>
        </tr>
        <tr>
            <td>Nomor Transaksi (NTPD)</td>
            <td>: <span class="ntpd">{{ $pajak->ntpd }}</span></td>
        </tr>
    </table>

    <p>Telah melunasi kewajiban pajak untuk tahun <strong>{{ $pajak->tahun_pajak }}</strong> dengan rincian pembayaran:</p>
    <table class="tabel-rincian">
        <thead>
            <tr>
                <th>Keterangan</th>
                <th>Jumlah (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Pokok Pajak</td>
                <td align="right">{{ number_format($pajak->nominal, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Sanksi Administrasi (Denda)</td>
                <td align="right">{{ number_format($pajak->denda, 0, ',', '.') }}</td>
            </tr>
            <tr style="background-color: #eee;">
                <td><strong>TOTAL PEMBAYARAN</strong></td>
                <td align="right"><strong>{{ number_format($pajak->nominal + $pajak->denda, 0, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>Banjarmasin, {{ \Carbon\Carbon::parse($pajak->tanggal_bayar)->format('d F Y') }}</p>
        <p>Kepala Dinas,</p>
        <div style="height: 80px;"></div>
        <p><strong>DISKOMINFOTIK BANJARMASIN</strong></p>
        <p style="font-size: 8pt;"><i>Dokumen ini sah dan dicetak secara sistem</i></p>
    </div>
</body>

</html>
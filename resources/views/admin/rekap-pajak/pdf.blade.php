<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Realisasi Pajak Kendaraan</title>
    <style>
        /* Standar Naskah Dinas menggunakan Times New Roman */
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 11pt;
            /* Standar ukuran font dokumen resmi */
            line-height: 1.3;
            margin: 0.5cm 1cm;
        }

        /* Styling KOP SURAT */
        .kop-container {
            width: 100%;
            border-bottom: 3px solid #000;
            padding-bottom: 2px;
            margin-bottom: 2px;
        }

        /* Garis ganda di bawah KOP */
        .kop-border-bottom {
            border-bottom: 1px solid #000;
            margin-bottom: 20px;
        }

        .logo-placeholder {
            float: left;
            width: 80px;
            /* Sesuaikan jika ada file logo */
            height: 90px;
        }

        .kop-text {
            text-align: center;
        }

        .kop-text h2 {
            margin: 0;
            font-size: 14pt;
            text-transform: uppercase;
        }

        .kop-text h1 {
            margin: 0;
            font-size: 16pt;
            text-transform: uppercase;
        }

        .kop-text p {
            margin: 2px 0;
            font-size: 10pt;
            font-style: italic;
        }

        /* Styling Isi Dokumen */
        .judul-laporan {
            text-align: center;
            font-weight: bold;
            font-size: 12pt;
            text-decoration: underline;
            text-transform: uppercase;
            margin-top: 10px;
        }

        .periode-text {
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table.data-table th,
        table.data-table td {
            border: 1px solid black;
            padding: 6px;
            font-size: 10pt;
        }

        table.data-table th {
            background-color: #e9e9e9;
            text-transform: uppercase;
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .font-bold {
            font-weight: bold;
        }

        /* Styling Tanda Tangan (Titimangsa) */
        .ttd-container {
            width: 100%;
            margin-top: 40px;
        }

        .ttd-table {
            width: 100%;
            border: none;
        }

        .ttd-table td {
            border: none;
            text-align: center;
        }

        .signature-space {
            height: 70px;
            /* Ruang untuk tanda tangan/stempel */
        }
    </style>
</head>

<body>

    {{-- ================= KOP SURAT RESMI ================= --}}
    <div class="kop-container">
        <table style="width: 100%; border: none;">
            <tr>
                {{-- Jika ada logo, ganti teks ini dengan tag <img> --}}
                <td width="15%" class="text-center">
                    {{-- <img src="path_to_logo_pemko.png" width="70"> --}}
                    <strong>LOGO</strong>
                </td>
                <td width="85%" class="kop-text">
                    <h2>PEMERINTAH KOTA BANJARMASIN</h2>
                    <h1>DINAS KOMUNIKASI, INFORMATIKA DAN STATISTIK</h1>
                    <p>Gedung Blok B, Jl. RE Martadinata No.1 Lt. Dasar, Kertak Baru Ilir, Banjarmasin Tengah</p>
                    <p>Kota Banjarmasin, Kalimantan Selatan 70111</p>
                </td>
            </tr>
        </table>
    </div>
    <div class="kop-border-bottom"></div>

    {{-- ================= JUDUL DOKUMEN ================= --}}
    <div class="judul-laporan">LAPORAN REALISASI PAJAK KENDARAAN BERMOTOR</div>
    <div class="periode-text">
        PERIODE: {{ strtoupper($filter['bulan'] ?? now()->translatedFormat('F')) }} {{ $filter['tahun'] ?? now()->year }}
    </div>

    {{-- ================= TABEL DATA ================= --}}
    <table class="data-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Wajib Pajak</th>
                <th width="15%">No. Polisi</th>
                <th width="10%">Tahun</th>
                <th width="15%">Nominal</th>
                <th width="15%">Denda</th>
                <th width="20%">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pajaks as $i => $p)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td>{{ $p->kendaraan->user->name }}</td>
                <td class="text-center" style="font-family: monospace;">{{ $p->kendaraan->no_polisi }}</td>
                <td class="text-center">{{ $p->tahun_pajak }}</td>
                <td class="text-right">Rp {{ number_format($p->nominal, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($p->denda, 0, ',', '.') }}</td>
                <td class="text-right font-bold">Rp {{ number_format($p->nominal + $p->denda, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="font-bold" style="background-color: #f9f9f9;">
                <td colspan="4" class="text-center">TOTAL REALISASI</td>
                <td class="text-right">Rp {{ number_format($rekap['total_pajak'], 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($rekap['total_denda'], 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($rekap['total_bayar'], 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    {{-- ================= TANDA TANGAN (TITIMANGSA) ================= --}}
    <div class="ttd-container">
        <table class="ttd-table">
            <tr>
                <td width="60%"></td>
                <td>
                    Banjarmasin, {{ now()->translatedFormat('d F Y') }}<br>
                    <strong>Kepala Dinas,</strong>
                    <div class="signature-space"></div>
                    <strong><u>NAMA KEPALA DINAS, S.Kom., M.T.</u></strong><br>
                    NIP. 19XXXXXXXXXXXXXXX
                </td>
            </tr>
        </table>
    </div>

    <div style="margin-top: 30px; font-size: 8pt; color: #555;">
        <p><i>Catatan: Dokumen ini diterbitkan secara elektronik melalui Sistem Monitoring Pajak Kendaraan Kota Banjarmasin dan merupakan data resmi yang sah.</i></p>
    </div>

</body>

</html>
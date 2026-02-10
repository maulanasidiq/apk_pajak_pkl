<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Tunggakan Pajak</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 11pt;
            line-height: 1.5;
            margin: 0.5cm 1cm;
        }

        /* KOP SURAT */
        .kop-container {
            width: 100%;
            border-bottom: 3px double #000;
            /* Garis ganda standar surat dinas */
            padding-bottom: 5px;
            margin-bottom: 20px;
        }

        .kop-table {
            width: 100%;
            border: none;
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
            letter-spacing: 1px;
        }

        .kop-text p {
            margin: 1px 0;
            font-size: 9pt;
            font-style: italic;
        }

        /* ISI DOKUMEN */
        .judul-dokumen {
            text-align: center;
            font-weight: bold;
            font-size: 12pt;
            text-decoration: underline;
            text-transform: uppercase;
            margin-top: 15px;
            margin-bottom: 25px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10pt;
        }

        .data-table th,
        .data-table td {
            border: 1px solid black;
            padding: 8px;
        }

        .data-table th {
            background-color: #f0f0f0;
            text-transform: uppercase;
            font-weight: bold;
            text-align: center;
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

        /* TANDA TANGAN */
        .ttd-container {
            width: 100%;
            margin-top: 50px;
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
            height: 80px;
        }
    </style>
</head>

<body>

    {{-- ================= KOP SURAT RESMI ================= --}}
    <div class="kop-container">
        <table class="kop-table">
            <tr>
                <td width="15%" class="text-center">
                    {{-- Ganti teks ini dengan <img src="{{ public_path('img/logo-pemko.png') }}" width="75"> --}}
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

    {{-- ================= JUDUL LAPORAN ================= --}}
    <div class="judul-dokumen">LAPORAN TUNGGAKAN PAJAK KENDARAAN BERMOTOR</div>

    {{-- ================= TABEL DATA ================= --}}
    <table class="data-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Wajib Pajak</th>
                <th width="15%">No. Polisi</th>
                <th width="15%">Jatuh Tempo</th>
                <th width="15%">Pajak Pokok</th>
                <th width="15%">Denda</th>
                <th width="15%">Total Tagihan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pajaks as $i => $p)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td>{{ $p->kendaraan->user->name }}</td>
                <td class="text-center" style="font-family: monospace;">{{ $p->kendaraan->no_polisi }}</td>
                <td class="text-center">{{ \Carbon\Carbon::parse($p->tanggal_jatuh_tempo)->format('d/m/Y') }}</td>
                <td class="text-right">Rp {{ number_format($p->nominal, 0, ',', '.') }}</td>
                <td class="text-right" style="color: #d00;">Rp {{ number_format($p->denda, 0, ',', '.') }}</td>
                <td class="text-right font-bold">Rp {{ number_format($p->nominal + $p->denda, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="font-bold" style="background-color: #eaeaea;">
                <td colspan="4" class="text-center">TOTAL PIUTANG DAERAH</td>
                <td class="text-right">Rp {{ number_format($rekap['total_pajak'], 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($rekap['total_denda'], 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($rekap['total_piutang'], 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    {{-- ================= TANDA TANGAN ================= --}}
    <div class="ttd-container">
        <table class="ttd-table">
            <tr>
                <td width="65%"></td>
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

    <div style="margin-top: 40px; font-size: 8pt; color: #666; font-style: italic;">
        <p>Catatan: Laporan ini dihasilkan secara otomatis oleh Sistem Informasi Pajak Kendaraan Bermotor Kota Banjarmasin untuk keperluan administrasi dan penagihan piutang daerah.</p>
    </div>

</body>

</html>
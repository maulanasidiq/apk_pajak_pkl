<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Pajak Kendaraan Bermotor</title>
    <style>
        body {
            font-family: "Times New Roman", serif;
            font-size: 12px;
        }

        .kop {
            text-align: center;
            line-height: 1.3;
        }

        .kop h2,
        .kop h3 {
            margin: 0;
        }

        .kop p {
            margin: 2px 0;
            font-size: 11px;
        }

        hr {
            border: 1px solid black;
            margin: 8px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid black;
            padding: 5px;
            text-align: center;
        }

        th {
            background-color: #f0f0f0;
        }

        .text-left {
            text-align: left;
        }

        .ttd {
            width: 100%;
            margin-top: 40px;
        }

        .ttd td {
            border: none;
            text-align: center;
        }
    </style>
</head>

<body>

    {{-- ================= KOP SURAT ================= --}}
    <div class="kop">
        <h2>PEMERINTAH KOTA BANJARMASIN</h2>
        <h3>BADAN PENGELOLA PAJAK DAN RETRIBUSI DAERAH</h3>
        <p>Jl. RE. Martadinata No. 1 Banjarmasin 70111</p>
        <p>Telepon (0511) 3361234 | Email: bppd@banjarmasinkota.go.id</p>
    </div>

    <hr>

    {{-- ================= JUDUL ================= --}}
    <h3 style="text-align:center; margin-top:10px;">
        LAPORAN REALISASI PAJAK KENDARAAN BERMOTOR
    </h3>

    <p style="text-align:center;">
        Periode:
        {{ $filter['bulan'] ?? '-' }}/{{ $filter['tahun'] ?? '-' }}
    </p>

    {{-- ================= TABEL DATA ================= --}}
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Wajib Pajak</th>
                <th>No Polisi</th>
                <th>Tahun Pajak</th>
                <th>Nominal</th>
                <th>Denda</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pajaks as $i => $p)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td class="text-left">{{ $p->kendaraan->user->name }}</td>
                <td>{{ $p->kendaraan->no_polisi }}</td>
                <td>{{ $p->tahun_pajak }}</td>
                <td>Rp {{ number_format($p->nominal,0,',','.') }}</td>
                <td>Rp {{ number_format($p->denda,0,',','.') }}</td>
                <td>Rp {{ number_format($p->nominal + $p->denda,0,',','.') }}</td>
            </tr>
            @endforeach
        </tbody>

        {{-- TOTAL --}}
        <tfoot>
            <tr style="font-weight:bold;">
                <td colspan="4">TOTAL</td>
                <td>Rp {{ number_format($rekap['total_pajak'],0,',','.') }}</td>
                <td>Rp {{ number_format($rekap['total_denda'],0,',','.') }}</td>
                <td>Rp {{ number_format($rekap['total_bayar'],0,',','.') }}</td>
            </tr>
        </tfoot>
    </table>

    {{-- ================= TANDA TANGAN ================= --}}
    <table class="ttd">
        <tr>
            <td width="60%"></td>
            <td>
                Banjarmasin, {{ now()->translatedFormat('d F Y') }}<br>
                Kepala Badan Pengelola Pajak<br><br><br><br>

                <u><b>NAMA KEPALA BADAN</b></u><br>
                NIP. 196XXXXXXXXXXXXX
            </td>
        </tr>
    </table>

    {{-- ================= CAP / STEMPEL ================= --}}
    <p style="text-align:right; font-size:11px; margin-top:10px;">
        <i>Dokumen ini sah tanpa tanda tangan basah</i>
    </p>

</body>

</html>
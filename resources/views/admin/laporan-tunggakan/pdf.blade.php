<h2 align="center">PEMERINTAH KOTA BANJARMASIN</h2>
<h3 align="center">LAPORAN TUNGGAKAN PAJAK KENDARAAN BERMOTOR</h3>
<hr>

<table width="100%" border="1" cellpadding="5" cellspacing="0">
    <tr style="font-weight:bold;background:#f2f2f2">
        <th>No</th>
        <th>Wajib Pajak</th>
        <th>No Polisi</th>
        <th>Jatuh Tempo</th>
        <th>Pajak</th>
        <th>Denda</th>
        <th>Total</th>
    </tr>

    @foreach($pajaks as $i => $p)
    <tr>
        <td>{{ $i+1 }}</td>
        <td>{{ $p->kendaraan->user->name }}</td>
        <td>{{ $p->kendaraan->no_polisi }}</td>
        <td>{{ \Carbon\Carbon::parse($p->tanggal_jatuh_tempo)->format('d-m-Y') }}</td>
        <td>Rp {{ number_format($p->nominal,0,',','.') }}</td>
        <td>Rp {{ number_format($p->denda,0,',','.') }}</td>
        <td>Rp {{ number_format($p->nominal + $p->denda,0,',','.') }}</td>
    </tr>
    @endforeach

    <tr style="font-weight:bold;background:#eaeaea">
        <td colspan="4" align="center">TOTAL PIUTANG</td>
        <td>Rp {{ number_format($rekap['total_pajak'],0,',','.') }}</td>
        <td>Rp {{ number_format($rekap['total_denda'],0,',','.') }}</td>
        <td>Rp {{ number_format($rekap['total_piutang'],0,',','.') }}</td>
    </tr>
</table>

<br><br>

<table width="100%">
    <tr>
        <td width="70%"></td>
        <td align="center">
            Banjarmasin, {{ now()->format('d F Y') }}<br><br><br>
            <b>KEPALA DINAS</b><br>
            Pendapatan Daerah<br><br><br>
            ________________________
        </td>
    </tr>
</table>
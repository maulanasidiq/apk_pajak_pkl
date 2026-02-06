<table border="1" cellpadding="6" cellspacing="0">
    <thead style="font-weight:bold;background:#f0f0f0">
        <tr>
            <th>No</th>
            <th>Wajib Pajak</th>
            <th>No Polisi</th>
            <th>Jatuh Tempo</th>
            <th>Pajak Pokok</th>
            <th>Denda</th>
            <th>Total Piutang</th>
        </tr>
    </thead>

    <tbody>
        @foreach($pajaks as $i => $p)
        @php
        $denda = \App\Services\PajakService::hitungDenda($p);
        $total = $p->nominal + $denda;
        @endphp
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $p->kendaraan->user->name }}</td>
            <td>{{ $p->kendaraan->no_polisi }}</td>
            <td>{{ $p->tanggal_jatuh_tempo }}</td>
            <td>{{ $p->nominal }}</td>
            <td>{{ $denda }}</td>
            <td>{{ $total }}</td>
        </tr>
        @endforeach
    </tbody>

    <tfoot style="font-weight:bold;background:#eaeaea">
        <tr>
            <td colspan="4" align="center">TOTAL</td>
            <td>{{ $rekap['total_pajak'] }}</td>
            <td>{{ $rekap['total_denda'] }}</td>
            <td>{{ $rekap['total_piutang'] }}</td>
        </tr>
    </tfoot>
</table>
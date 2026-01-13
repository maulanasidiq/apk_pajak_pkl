<table>
    <tr>
        <td colspan="7" align="center">
            <strong>PEMERINTAH KOTA</strong>
        </td>
    </tr>
    <tr>
        <td colspan="7" align="center">
            <strong>LAPORAN PAJAK KENDARAAN BERMOTOR</strong>
        </td>
    </tr>
    <tr>
        <td colspan="7"></td>
    </tr>

    <tr style="font-weight:bold; background:#dbeafe">
        <td>No</td>
        <td>Wajib Pajak</td>
        <td>No Polisi</td>
        <td>Tahun</td>
        <td>Nominal</td>
        <td>Denda</td>
        <td>Total</td>
    </tr>

    @foreach($pajaks as $i => $p)
    <tr>
        <td>{{ $i + 1 }}</td>
        <td>{{ $p->kendaraan->user->name }}</td>
        <td>{{ $p->kendaraan->no_polisi }}</td>
        <td>{{ $p->tahun_pajak }}</td>
        <td>{{ $p->nominal }}</td>
        <td>{{ $p->denda }}</td>
        <td>{{ $p->nominal + $p->denda }}</td>
    </tr>
    @endforeach

    <tr>
        <td colspan="7"></td>
    </tr>

    <tr style="font-weight:bold">
        <td colspan="6">TOTAL PEMBAYARAN</td>
        <td>{{ $rekap['total_bayar'] }}</td>
    </tr>
</table>
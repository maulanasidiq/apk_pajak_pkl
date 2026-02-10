<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StatistikJenisExport implements FromCollection, WithHeadings, WithMapping
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return ['Jenis Kendaraan', 'Jumlah Unit', 'Total Pajak Pokok', 'Total Denda'];
    }

    public function map($item): array
    {
        return [
            $item->jenis_kendaraan,
            $item->jumlah_unit . ' Unit',
            'Rp ' . number_format($item->total_nominal),
            'Rp ' . number_format($item->total_denda),
        ];
    }
}

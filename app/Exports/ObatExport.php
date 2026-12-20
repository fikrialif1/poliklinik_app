<?php

namespace App\Exports;

use App\Models\Obat;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ObatExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    private int $rowNumber = 0;

    /**
     * Query seluruh data obat diurutkan berdasarkan nama obat.
     */
    public function query()
    {
        return Obat::query()->orderBy('nama_obat');
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Obat',
            'Kemasan',
            'Stok',
            'Harga',
        ];
    }

    /**
     * Memetakan setiap baris model Obat ke kolom Excel dengan format rupiah rapi.
     */
    public function map($obat): array
    {
        return [
            ++$this->rowNumber,
            $obat->nama_obat,
            $obat->kemasan ?? '-',
            (string) ($obat->stok ?? 0),
            'Rp ' . number_format($obat->harga ?? 0, 0, ',', '.'),
        ];
    }

    /**
     * Menebalkan baris header (baris 1).
     */
    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}

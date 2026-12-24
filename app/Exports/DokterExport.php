<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DokterExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    private int $rowNumber = 0;

    /**
     * Query data dokter dengan eager loading relasi poli untuk mencegah N+1 query.
     */
    public function query()
    {
        return User::query()
            ->where('role', 'dokter')
            ->with('poli')
            ->orderBy('nama');
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama',
            'Email',
            'Poli',
            'No HP',
            'Alamat',
        ];
    }

    /**
     * Memetakan setiap baris model User (dokter) ke kolom Excel.
     */
    public function map($dokter): array
    {
        return [
            ++$this->rowNumber,
            $dokter->nama,
            $dokter->email,
            $dokter->poli?->nama_poli ?? '-',
            $dokter->no_hp ?? '-',
            $dokter->alamat ?? '-',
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

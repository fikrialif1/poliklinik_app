<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PasienExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    private int $rowNumber = 0;

    /**
     * Query seluruh data pasien diurutkan berdasarkan nama.
     */
    public function query()
    {
        return User::query()
            ->where('role', 'pasien')
            ->orderBy('nama');
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama',
            'No RM',
            'No KTP',
            'Email',
            'No HP',
            'Alamat',
        ];
    }

    /**
     * Memetakan setiap baris model User (pasien) ke kolom Excel.
     */
    public function map($pasien): array
    {
        return [
            ++$this->rowNumber,
            $pasien->nama,
            $pasien->no_rm ?? '-',
            $pasien->no_ktp ?? '-',
            $pasien->email,
            $pasien->no_hp ?? '-',
            $pasien->alamat ?? '-',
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

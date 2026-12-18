<?php

namespace App\Exports;

use App\Models\dudiModel;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class DudiExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(private readonly Collection $dudis) {}

    public function collection(): Collection
    {
        return $this->dudis;
    }

    public function headings(): array
    {
        return [
            'Nama DUDI',
            'Alamat',
            'Telepon',
            'PIC',
            'Jurusan',
            'Guru Pembimbing',
        ];
    }

    public function map(mixed $row): array
    {
        /** @var dudiModel $row */
        return [
            $row->nama,
            $row->alamat,
            $row->telp,
            $row->pic,
            $row->jurusan?->nama,
            $row->guru?->nama,
        ];
    }
}

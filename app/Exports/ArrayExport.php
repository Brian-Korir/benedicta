<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Support\Collection;

class ArrayExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    /**
     * @param  array<int, string>  $headings
     * @param  array<int, array<int, mixed>>|Collection<int, array<int, mixed>>  $rows
     */
    public function __construct(public array $headings, public array|Collection $rows)
    {
    }

    public function collection(): Collection
    {
        return $this->rows instanceof Collection ? $this->rows : collect($this->rows);
    }

    public function headings(): array
    {
        return $this->headings;
    }
}

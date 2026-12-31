<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

/**
 * Reads the first worksheet into a Collection of associative rows.
 * Heading normalization (snake_case) is handled by Maat; the
 * LearnerImportService then maps common KEMIS/NEMIS header variants.
 */
class LearnerRowsImport implements ToCollection, WithHeadingRow
{
    public Collection $rows;

    public function collection(Collection $rows): void
    {
        $this->rows = $rows;
    }
}

<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class ImportToCollectionFullfill implements ToCollection
{
    protected static $_data = [];

    public function collection(Collection $rows) {
        return $rows;
    }

}

<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ImportReport implements WithMultipleSheets
{

    protected $unite_id;

    public function __construct($id)
    {
        $this->unite_id = $id;

    }

    public function sheets(): array
    {
        return [
            new ImportFullfill($this->unite_id),
            new ImportChute($this->unite_id),
        ];
    }
}

<?php

namespace App\Imports;

use App\Models\Line;
use Maatwebsite\Excel\Concerns\ToModel;

class ImportChute implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */

    protected $unite_id;

    public function __construct($id)
    {
        $this->unite_id = $id;

    }

    public function model(array $row)
    {

            return new Line([
                //
                'heure_chute'=>$row[0]?$row[0]:null,
                'before_chute'=>is_numeric(trim($row[1],' L'))?trim($row[1],' L'):-1,
                'after_chute'=>is_numeric(trim($row[2],' L'))?trim($row[2],' L'): -1,
                'chute'=>is_numeric(trim($row[3],' L'))?trim($row[3],' L'): -1,
                'tableau_id'=>2,
                'unite_id'=>$this->unite_id,
            ]);

    }
}

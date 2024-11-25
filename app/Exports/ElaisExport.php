<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ElaisExport implements WithMultipleSheets
{
    use Exportable;
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function sheets(): array
    {
        $sheets = [];

        /* for ($month = 1; $month <= 12; $month++) {
            $sheets[] = new InvoicesPerMonthSheet($this->year, $month);
        } */
        if(isset($this->data['parcours']['data'])){
            $sheets[] = new ElaisParcoursExport($this->data['parcours']['data'],$this->data['parcours']['style']);
        }
        if(isset($this->data['parkings']['data'])){
            $sheets[] = new ElaisParkingsExport($this->data['parkings']['data'],$this->data['parkings']['style']);
        }
        if(isset($this->data['weekend']['data'])){
            $sheets[] = new ElaisWeekendExport($this->data['weekend']['data'],$this->data['weekend']['style']);
        }
        if(isset($this->data['violations']['data'])){
            $sheets[] = new ElaisViolationsExport($this->data['violations']['data'],$this->data['violations']['style']);
        }
        if(isset($this->data['eco']['data'])){
            $sheets[] = new ElaisEcoExport($this->data['eco']['data'],$this->data['eco']['style']);
        }
        if(isset($this->data['nuit']['data'])){
            $sheets[] = new ElaisNuitExport($this->data['nuit']['data'],$this->data['nuit']['style']);
        }

        return $sheets;
    }


}

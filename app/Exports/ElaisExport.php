<?php
namespace App\Exports;

use App\Invoice;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnLimit;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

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

        $sheets[] = new ElaisParcoursExport($this->data['parcours']['data'],$this->data['parcours']['style']);
        $sheets[] = new ElaisParkingsExport($this->data['parkings']['data'],$this->data['parkings']['style']);
        $sheets[] = new ElaisWeekendExport($this->data['weekend']['data'],$this->data['weekend']['style']);
        $sheets[] = new ElaisViolationsExport($this->data['violations']['data'],$this->data['violations']['style']);
        $sheets[] = new ElaisEcoExport($this->data['eco']['data'],$this->data['eco']['style']);
        $sheets[] = new ElaisNuitExport($this->data['nuit']['data'],$this->data['nuit']['style']);

        return $sheets;
    }


}

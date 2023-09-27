<?php
namespace App\Exports\Regal;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ZoneExport implements FromView, ShouldAutoSize,WithTitle
{

    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    private function getColors(){
        return ['orange'=>'FCE4D6','grey'=>'B4C6E7','green'=>'E1EDD9','yellow'=>'FDFD01','red'=>'FF3000'];
    }

    public function title(): string
    {
        return "Zones";
    }



    public function view(): View
    {
        return view('Rapports.Excel.Regal.zones', [
            'data' => $this->data,
        ]);
    }
}

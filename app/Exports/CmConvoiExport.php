<?php
namespace App\Exports;

use App\Invoice;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CmConvoiExport implements FromView, ShouldAutoSize, WithStyles
{

    protected $data;
    protected $bold;

    public function __construct($data, $b)
    {
        $this->data = $data;
        $this->bold = $b;
    }

    private function getColors(){
        return ['orange'=>'FCE4D6','grey'=>'B4C6E7','green'=>'E1EDD9','yellow'=>'FDFD01','red'=>'FF3000'];
    }

    public function styles(Worksheet $sheet)
    {
        $rows = [];
        $sheet->getStyle('C1')
        ->getFill()
        ->applyFromArray(
            [
                'fillType' => 'solid','rotation' => 0,
                'color' => ['rgb' => $this->getColors()['orange']],
                'font'=>['bold'=>true, 'size'=>28],
                'alignment'=>'center'
            ]
        );
        $sheet->getStyle('A3:D3')
        ->getFill()
        ->applyFromArray(
            [
                'fillType' => 'solid','rotation' => 0,
                'color' => ['rgb' => 'E0E0E0'],
                'font'=>['bold'=>true, 'size'=>22],
                'alignment'=>'center'
            ]
        );
        $sheet->getStyle('C1')
         ->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        foreach($this->bold as $b){
            $rows['A'.$b.':D'.$b]=['font' => ['bold' => true, 'size'=>14]];
            $sheet->getStyle('A'.$b.':D'.$b)
            ->getFill()
        ->applyFromArray(
            [
                'fillType' => 'solid',
                'rotation' => 0,
                'color' => ['rgb' => 'FFFF66'],
                'font'=>['bold'=>true, 'size'=>20],
                'alignment'=>'center',
            ]
        );
        }
        $rows['A3:D3']=['font' => ['bold' => true, 'size'=>16]];
        $rows['C1'] = ['font'=>['bold'=>true, 'size'=>28]];
         return $rows;
    }



    public function view(): View
    {
        return view('Rapports.Excel.cm-convoi', [
            'tds' => $this->data
        ]);
    }
}

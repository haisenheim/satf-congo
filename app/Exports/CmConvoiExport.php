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

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('C1')
        ->getFill()
        ->applyFromArray(
            [
                'fillType' => 'solid','rotation' => 0,
                'color' => ['rgb' => 'FFC300'],
                'font'=>['bold'=>true, 'size'=>28],
                'alignment'=>'center'
            ]
        );
        $sheet->getStyle('C1')
         ->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        foreach($this->bold as $b){
            $sheet->getStyle($b)
            ->getFill()
        ->applyFromArray(
            [
                'fillType' => 'solid','rotation' => 0,
                'color' => ['rgb' => 'DDDDDD'],
                'font'=>['bold'=>true, 'size'=>16],
            ]
        );
        }
         return [
            // Style the first row as bold text.

            3    => ['font' => ['bold' => true, 'size'=>14]],
            'C1' => ['font'=>['bold'=>true, 'size'=>28],],
        ];
    }



    public function view(): View
    {
        return view('Rapports.Excel.cm-convoi', [
            'tds' => $this->data
        ]);
    }
}

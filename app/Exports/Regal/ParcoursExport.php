<?php
namespace App\Exports\Regal;

use App\Invoice;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ParcoursExport implements FromView, ShouldAutoSize, WithStyles, WithTitle
{

    protected $table;
    protected $bold;

    public function __construct($table,$bold)
    {
        $this->table = $table;
        $this->bold = $bold;
    }

    private function getColors(){
        return ['orange'=>'FF3D00','grey'=>'B4C6E7','green'=>'E1EDD9','yellow'=>'FDFD01','red'=>'FF3000'];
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
        $sheet->getStyle('C1')
         ->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        $sheet->getStyle(3)->getFont()->setColor(new Color('555555'));

         foreach($this->bold as $b){
            $sheet->getStyle('A'.$b.':I'.$b)
            ->getFill()
        ->applyFromArray(
            [
                'fillType' => 'solid','rotation' => 0,
                'color' => ['rgb' => 'FFC300'],
                'font'=>['bold'=>true, 'size'=>16],
            ]
        );
        $rows['A'.$b.':I'.$b] = ['font'=>['bold'=>true, 'size'=>16]];
        }
        $rows[3] = [
            'font' => ['bold' => true, 'size'=>18],
            'color' => ['rgb' => '000000'],
        ];
       $rows['C1'] = ['font'=>['bold'=>true, 'size'=>28]];
        return $rows;
        /* return [
            // Style the first row as bold text.

            3    => [
                        'font' => ['bold' => true, 'size'=>13],
                        'color' => ['rgb' => 'DDDDDD'],
                    ],
            'C1' => ['font'=>['bold'=>true, 'size'=>28],],
        ];*/
    }


    public function view(): View
    {
        //dd($this->table);
        return view('Rapports.Excel.elais-parcours', [
            'tds' => $this->table
        ]);
    }

    public function title(): string
    {
        return "Parcours";
    }
}

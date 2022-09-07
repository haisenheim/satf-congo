<?php
namespace App\Exports;

use App\Invoice;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ElaisWeekendExport implements FromView, ShouldAutoSize, WithStyles, WithTitle
{

    protected $table;
    protected $bold;

    public function __construct($table,$bold)
    {
        $this->table = $table;
        $this->bold = $bold;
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

        $sheet->getStyle(3)->getFont()->setColor(new Color('DDDDDD'));

         foreach($this->bold as $b){
            $sheet->getStyle('A'.$b.':I'.$b)
            ->getFill()
        ->applyFromArray(
            [
                'fillType' => 'solid','rotation' => 0,
                'color' => ['rgb' => 'FFC300'],
                'font'=>['bold'=>true, 'size'=>12],
            ]
        );
        $rows['A'.$b.':I'.$b] = ['font'=>['bold'=>true, 'size'=>16]];
        }
        $rows[3] = [
            'font' => ['bold' => true, 'size'=>18],
            'color' => ['rgb' => $this->colors['black']],
        ];
        $rows['C1'] = ['font'=>['bold'=>true, 'size'=>28]];
         return $rows;
    }


    public function view(): View
    {
        return view('Rapports.Excel.elais-weekend', [
            'tds' => $this->table
        ]);
    }

    public function title(): string
    {
        return "Conduite le weekend";
    }
}

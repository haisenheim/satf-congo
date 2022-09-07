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
use App\Helpers\Colors;

class ElaisParkingsExport implements FromView, ShouldAutoSize, WithStyles, WithTitle
{

    protected $table;
    protected $bold;
    protected $colors;

    public function __construct($table,$bold)
    {
        $this->table = $table;
        $this->bold = $bold;
        $this->colors = Colors::getColors();
    }

    public function styles(Worksheet $sheet)
    {
        $rows = [];
        $sheet->getStyle('C1')
        ->getFill()
        ->applyFromArray(
            [
                'fillType' => 'solid','rotation' => 0,
                'color' => ['rgb' => $this->colors['orange']],
                'font'=>['bold'=>true, 'size'=>28],
                'alignment'=>'center'
            ]
        );
        $sheet->getStyle('C1')
         ->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        $sheet->getStyle(3)->getFont()->setColor(new Color('DDDDDD'));

         foreach($this->bold as $b){
            $sheet->getStyle('A'.$b.':F'.$b)
            ->getFill()
        ->applyFromArray(
            [
                'fillType' => 'solid','rotation' => 0,
                'color' => ['rgb' => 'FFC300'],
                'font'=>['bold'=>true, 'size'=>12],
            ]
        );
        $rows['A'.$b.':F'.$b] = ['font'=>['bold'=>true, 'size'=>16]];
        }
        $rows[3] = [
            'font' => ['bold' => true, 'size'=>18],
            'color' => ['rgb' => $this->colors['black']],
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
        ]; */
    }


    public function view(): View
    {
        return view('Rapports.Excel.elais-parkings', [
            'tds' => $this->table
        ]);
    }

    public function title(): string
    {
        return "Parkings";
    }
}

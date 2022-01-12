<?php
namespace App\Exports;

use App\Invoice;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnLimit;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ElaisViolationsExport implements FromView, ShouldAutoSize, WithStyles, WithTitle, WithColumnWidths
{

    protected $table;
    protected $bold;

    public function __construct($table,$bold)
    {
        $this->table = $table;
        $this->bold = $bold;
    }

    public function columnWidths(): array
    {
        return [
            'E' => 50,
        ];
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

        $sheet->getStyle(3)->getFont()->setColor(new Color(COLOR::COLOR_GREY));

         foreach($this->bold as $b){
            $sheet->getStyle($b)
            ->getFill()
        ->applyFromArray(
            [
                'fillType' => 'solid','rotation' => 0,
                'color' => ['rgb' => 'FFC300'],
                'font'=>['bold'=>true, 'size'=>12],
            ]
        );
        }
         return [
            // Style the first row as bold text.

            3    => [
                        'font' => ['bold' => true, 'size'=>13],
                        'color' => ['rgb' => 'DDDDDD'],
                    ],
            'C1' => ['font'=>['bold'=>true, 'size'=>28],],
        ];
    }


    public function view(): View
    {
        return view('Rapports.Excel.elais-violations', [
            'tds' => $this->table
        ]);
    }

    public function title(): string
    {
        return "Violations";
    }
}

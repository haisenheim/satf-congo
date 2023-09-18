<?php
namespace App\Exports\Regal;

use App\Helpers\Colors;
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

class EcoExport implements FromView, ShouldAutoSize, WithStyles, WithTitle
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

        $sheet->getStyle(3)->getFont()->setColor(new Color($this->colors['black']));
         $k=4;
       // dd($this->bold);
        $b=0;
        //$cur = 0;
       // $yet = [];
         for($i=0; $i<count($this->table)-1; $i++){
            if(in_array($this->table[$i][0],$this->bold)){
                $b=$i+4;
                $p=array_search($this->table[$i][0],$this->bold);
                $this->bold[$p]="xxx";
               // $yet[] = $this->table[$i][0];
            }
            $k++;
            $sheet->getStyle('A'.$b.':F'.$b)
            ->getFill()
            ->applyFromArray(
                [
                    'fillType' => 'solid','rotation' => 0,
                    'color' => ['rgb' => $this->colors['yellow']],
                    'font'=>['bold'=>true, 'size'=>12],
                ]
            );
        $rows['A'.$b.':F'.$b] = ['font'=>['bold'=>true, 'size'=>16]];
        }
        $rows[3] = [
            'font' => ['bold' => true, 'size'=>18],
        ];
        $rows['C1'] = ['font'=>['bold'=>true, 'size'=>28]];
        return $rows;
    }


    public function view(): View
    {
        return view('Rapports.Excel.elais-eco', [
            'tds' => $this->table
        ]);
    }

    public function title(): string
    {
        return "Eco Driving";
    }
}

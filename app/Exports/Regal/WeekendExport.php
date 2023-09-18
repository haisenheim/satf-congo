<?php
namespace App\Exports\Regal;

use App\Helpers\Colors;
use App\Invoice;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class WeekendExport implements FromView, ShouldAutoSize, WithStyles, WithTitle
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

         foreach($this->bold as $b){
            $prev = $b-1;
            $sheet->getStyle('A'.$b.':I'.$b)
                    ->getFill()
                ->applyFromArray(
                    [
                        'fillType' => 'solid','rotation' => 0,
                        'color' => ['rgb' => $this->colors['yellow']],
                    ]
                );
                $rows['A'.$b.':I'.$b] = ['font'=>['bold'=>true, 'size'=>15]];
            if(in_array($prev,$this->bold)){
                $sheet->getStyle('A'.$prev.':I'.$prev)
                    ->getFill()
                ->applyFromArray(
                    [
                        'fillType' => 'solid','rotation' => 0,
                        'color' => ['rgb' => $this->colors['orange']],
                    ]
                );
                $rows['A'.$prev.':I'.$prev] = ['font'=>['bold'=>true, 'size'=>18]];
            }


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

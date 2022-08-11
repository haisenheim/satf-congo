<?php
namespace App\Exports\Sporafric;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class UnitConsoByWeekExport implements WithStyles, FromView, ShouldAutoSize, WithTitle
{
    use Exportable;
    protected $donnees;

    public function __construct($donnees)
    {
        //dd($unit);
        $this->donnees = $donnees;
    }

    public function getWeeks(){
        return $this->donnees['Consommation']['r'];
    }



    public function view(): View
    {
        //dd($this->table);
        return view('Rapports.Excel.unit_conso_by_week', [
            'unit' => $this->donnees
        ]);
    }

    public function title(): string
    {
        return 'Rapport de consommation - '.$this->donnees['unit'];
    }

    public function styles(Worksheet $sheet)
    {
        $weeks = $this->donnees['Consommation']['r'];
        $begin = 7;
        foreach($weeks as $week){
            $shift = count($week['r']);
            $end = $begin + $shift -1;
            $marge = 'A'.$begin.':A'.$end;
            $t1 = $end+1;
            $t2=$end+2;
            $marge2 =  'A'.$t1.':A'.$t2;

            $sheet->getStyle('A'.$begin.':A'.$end)->getFont()
            ->setColor(new Color('FE4800'))
            ->setBold(true)
            ->setSize(20);



            $sheet->getStyle($marge)
            ->getFill()

            ->applyFromArray(
                [
                    'fillType' => 'solid',
                    'rotation' => 45,
                    'color' => ['rgb' => 'B4C6E7'],
                    'font'=>['bold'=>true, 'size'=>15],
                    'alignment'=>'center'
                ]
            );
           $sheet->mergeCells($marge);
           $sheet->getStyle($marge)

            ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
            ->setTextRotation(45)
            ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->getStyle($marge2)
            ->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->mergeCells($marge2);
            $begin = $end +3;
        }
       /* $sheet->getStyle('B5')
        ->getFill()
        ->applyFromArray(
            [
                'fillType' => 'solid','rotation' => 0,
                'color' => ['rgb' => 'CCC'],
                'font'=>['bold'=>true, 'size'=>28],
                'alignment'=>'center'
            ]
        );*/
       // $sheet->getStyle('C1')
       //  ->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        //$sheet->getStyle(3)->getFont()->setColor(new Color('DDDDDD'));

        $sheet->getStyle('M5:N6')
            ->getFill()
            ->applyFromArray(
                [
                    'fillType' => 'solid',
                    'rotation' => 0,
                    'color' => ['rgb' => 'B4C6E7'],
                    'alignment'=>'center'
                ]
        );

        $sheet->getStyle('C5:C6')

            ->getFill()

            ->applyFromArray(
                [
                    'fillType' => 'solid',
                    'rotation' => 0,
                    'color' => ['rgb' => 'FCE4D6'],
                    'alignment'=>'center'
                ]
            );

        $sheet->getStyle('K5:K6')

            ->getFill()

            ->applyFromArray(
                [
                    'fillType' => 'solid',
                    'rotation' => 0,
                    'color' => ['rgb' => 'FCE4D6'],
                    'alignment'=>'center'
                ]
            );

        $sheet->getStyle('D5:H6')
            ->getFill()
            ->applyFromArray(
                [
                    'fillType' => 'solid',
                    'rotation' => 0,
                    'color' => ['rgb' => 'C6E0B4'],
                    'alignment'=>'center'
                ]
            );

        $sheet->getStyle('I5:J6')
            ->getFill()
            ->applyFromArray(
                [
                    'fillType' => 'solid',
                    'rotation' => 0,
                    'color' => ['rgb' => 'C6E0B4'],
                    'alignment'=>'center'
                ]
            );
        $sheet->getStyle('L5:L6')
            ->getFill()
            ->applyFromArray(
                [
                    'fillType' => 'solid',
                    'rotation' => 0,
                    'color' => ['rgb' => 'C6E0B4'],
                    'alignment'=>'center'
                ]
            );

        $sheet->getStyle('5:6')

            ->getFill()->applyFromArray(
                [
                    'fillType' => 'solid',
                    'rotation' => 0,
                    'color' => ['rgb' => 'FCE4D6'],
                    'alignment'=>'center'
                ]
            );
        $sheet->getStyle('A0:N80')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $sheet->getStyle('A0:N80')
       // ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
        ->getFont()
            ->setName('Calibri')
           // ->setBold(true)
            ->setSize(11)
            ;

        $sheet->mergeCells('B5:B6')
        ->mergeCells('C5:C6')
        ->mergeCells('A5:A6')
        ->mergeCells('H5:H6')
        ->mergeCells('K5:K6')
        ->mergeCells('L5:L6')
        ->mergeCells('M5:M6')
        ->mergeCells('N5:N6')
        ;

        /*  foreach($this->bold as $b){
            $sheet->getStyle($b)
            ->getFill()
        ->applyFromArray(
            [
                'fillType' => 'solid','rotation' => 0,
                'color' => ['rgb' => 'FFC300'],
                'font'=>['bold'=>true, 'size'=>12],
            ]
        );
        } */
         return [
            // Style the first row as bold text.

                    5   => [
                        'font' => ['bold' => true, 'size'=>11],
                        'color' => ['rgb' => 'FFC300'],
                    ],
                    6   => [
                        'font' => ['bold' => true, 'size'=>11],
                        'color' => ['rgb' => 'FFC300'],
                    ],

           // 'C1' => ['font'=>['bold'=>true, 'size'=>28],],
        ];
    }
}

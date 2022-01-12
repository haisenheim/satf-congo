<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStartRow;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class CmConvoiArrayExport implements FromArray, ShouldAutoSize,
WithHeadings, WithStartRow, WithDrawings, WithCustomStartCell
{

    protected $data;
    protected $logo;

    public function __construct($data)
    {
        $this->data = $data;
        $drawing = new Drawing();
        $drawing->setName('Logo');
        $drawing->setDescription('This is my logo');
        $drawing->setPath(public_path('/img/satf_logo.jpg'));
        $drawing->setHeight(240);
        $drawing->setCoordinates('A1');
        $this->logo = $drawing;
    }

    public function startRow(): int
    {
        return 50;
    }

    public function drawings()
    {
        return $this->logo;
    }

    public function array(): array
    {
        return $this->data;
    }


    public function startCell(): string
    {
        return 'A10';
    }

    public function headings(): array
    {
        return [
            'GROUPEMENT',
            'HEURE',
            'DESCRIPTION',
            'TOTAL',
        ];
    }


}

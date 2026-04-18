<?php

namespace App\Exports;

use App\Models\Journal;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class JournalExport implements
    FromCollection,
    WithMapping,
    ShouldAutoSize,
    WithStyles,
    WithEvents,
    WithCustomStartCell,
    WithStrictNullComparison
{
    protected $journals;

    public function __construct($journals)
    {
        $this->journals = $journals;
    }

    public function collection()
    {
        return $this->journals;
    }

    public function map($journal): array
    {
        return [
            '',
            $journal->title ?? '',
            $journal->description ?? '',
            $journal->date ? $journal->date->format('d-m-Y') : '',
            $journal->lesson?->name ?? '-',
            $journal->sick->pluck('profile.name')->implode(', ') ?: '-',
            $journal->permit->pluck('profile.name')->implode(', ') ?: '-',
            $journal->alpha->pluck('profile.name')->implode(', ') ?: '-',
        ];
    }

    public function startCell(): string
    {
        return 'A4';
    }

    public function styles(Worksheet $sheet)
    {
        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $journals = $this->journals;

                $classroomName = $journals->first()->classroom->name ?? '-';
                $exportDate   = now()->format('d-m-Y');

                // Header export
                $sheet->setCellValue('A1', "Data Jurnal Kelas {$classroomName}");
                $sheet->setCellValue('A2', "Tanggal Export: {$exportDate}");

                $sheet->mergeCells('A1:H1');
                $sheet->mergeCells('A2:H2');

                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 14],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                $sheet->getStyle('A2')->applyFromArray([
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // Header kolom manual
                $sheet->setCellValue('A3', 'No');
                $sheet->setCellValue('B3', 'Judul');
                $sheet->setCellValue('C3', 'Deskripsi');
                $sheet->setCellValue('D3', 'Tanggal');
                $sheet->setCellValue('E3', 'Mapel');
                $sheet->setCellValue('F3', 'Sakit');
                $sheet->setCellValue('G3', 'Izin');
                $sheet->setCellValue('H3', 'Alpha');

                $sheet->getStyle('A3:H3')->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'FF0000'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                // Nomor urut
                $highestRow = $sheet->getHighestDataRow();
                for ($row = 4; $row <= $highestRow; $row++) {
                    $sheet->setCellValue("A{$row}", $row - 3);
                }

                // Border
                $sheet->getStyle("A3:H{$highestRow}")->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN
                        ],
                    ],
                    'alignment' => ['wrapText' => true]
                ]);

                $sheet->freezePane('A4');
            }
        ];
    }
}

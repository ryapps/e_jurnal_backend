<?php

namespace App\Exports;

use App\Models\Attendance;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class AttendanceExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithEvents
{
    protected string $classroomId;

    public function __construct(string $classroomId)
    {
        $this->classroomId = $classroomId;
    }

    public function collection()
    {
        return Attendance::with(['profile', 'journal'])
            ->whereRelation('journal', 'classroom_id', $this->classroomId)
            // ->orderBy('journal.date') // Urutkan berdasarkan tanggal jurnal (lebih logis)
            // ->orderBy('profile.name')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Nama Siswa',
            'Tanggal Jurnal',
            'Status Kehadiran',
        ];
    }

    public function map($attendance): array
    {
        // Mapping status ke bahasa Indonesia
        $statusMap = [
            'sick' => 'Sakit',
            'permit' => 'Izin',
            'alpha' => 'Alpha',
        ];

        return [
            $attendance->profile?->name ?? '-',
            $attendance->journal?->date?->format('d M Y') ?? '-', // Format tanggal lebih manusiawi
            $statusMap[strtolower($attendance->status)] ?? ucfirst($attendance->status),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 12],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '2E5A88'], // Biru tua profesional
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestDataRow();
                $highestColumn = $sheet->getHighestDataColumn();
                $range = 'A1:' . $highestColumn . $highestRow;

                // Freeze header & auto-filter
                $sheet->freezePane('A2');
                $sheet->setAutoFilter($range);

                // Style umum: border, font, alignment
                $sheet->getStyle($range)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'A9A9A9'],
                        ],
                    ],
                    'font' => ['size' => 11, 'name' => 'Calibri'],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                    ],
                ]);

                // Atur tinggi baris header
                $sheet->getRowDimension(1)->setRowHeight(25);

                // Atur tinggi baris data
                for ($i = 2; $i <= $highestRow; $i++) {
                    $sheet->getRowDimension($i)->setRowHeight(20);
                }

                // Zebra striping (baris genap diberi warna latar lembut)
                for ($row = 2; $row <= $highestRow; $row++) {
                    $color = ($row % 2 === 0) ? 'F2F2F2' : 'FFFFFF';
                    $sheet->getStyle("A{$row}:{$highestColumn}{$row}")
                          ->getFill()
                          ->setFillType(Fill::FILL_SOLID)
                          ->getStartColor()
                          ->setRGB($color);
                }

                // Warna khusus untuk kolom Status (C)
                foreach (range(2, $highestRow) as $row) {
                    $cellValue = strtolower(trim($sheet->getCell("C{$row}")->getValue()));
                    $color = match ($cellValue) {
                        'sakit' => 'FFD700',   // Emas lembut
                        'izin' => '90EE90',    // Hijau muda
                        'alpha' => 'FFB6C1',   // Merah muda lembut (lebih ramah mata daripada merah terang)
                        default => 'FFFFFF',
                    };

                    $sheet->getStyle("C{$row}")
                          ->getFill()
                          ->setFillType(Fill::FILL_SOLID)
                          ->getStartColor()
                          ->setRGB($color);
                }
            }
        ];
    }
}

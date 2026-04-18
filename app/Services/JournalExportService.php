<?php

namespace App\Services;

use App\Contracts\Interfaces\JournalInterface;
use App\Exports\JournalExport;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelWriter;

class JournalExportService
{
    private JournalInterface $journalRepository;

    public function __construct(JournalInterface $journalRepository)
    {
        $this->journalRepository = $journalRepository;
    }

    //mendownload jurnal
    public function download(array $data)
    {
        $start = $data['start_date'] ?? null;
        $end = $data['end_date'] ?? null;
        $classroomId = $data['classroom_id'];
        $rawFilename = $data['filename'] ?? 'journal';
        $filename = $this->sanitizeFilename($rawFilename);

        $journals = $this->journalRepository->exportJournal($start, $end, $classroomId);

        $exportFilename = date('Ymd_His') . '-' . $filename . '.xlsx';

        return Excel::download(new JournalExport($journals), $exportFilename, ExcelWriter::XLSX);
    }

    //custom nama file yang di export
    private function sanitizeFilename(string $name): string
    {
        $name = preg_replace('/\s+/', '_', $name);
        $name = preg_replace('/[^A-Za-z0-9_\-]/', '', $name);
        return $name !== '' ? strtolower($name) : 'journal';
    }
}

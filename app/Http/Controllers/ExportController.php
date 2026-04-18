<?php
namespace App\Http\Controllers;

use App\Helpers\FileHelper;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Handlers\ExportHandler;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    protected FileHelper $fileHelper;
    protected ExportHandler $handler;

    public function __construct(FileHelper $fileHelper, ExportHandler $handler)
    {
        $this->fileHelper = $fileHelper;
        $this->handler    = $handler;
    }

    // Export Excel User
    public function exportUserExcel(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $filters = $request->all();
        try {
            return $this->handler->exportUserExcel($filters, $perPage);
        } catch (\Exception $th) {
            return ResponseHelper::error('Gagal Export Excel: ' . $th->getMessage(), 400);
        }
    }

    // Export PDF User
    public function exportUserPDF(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $filters = $request->all();
        try {
            return $this->handler->exportUserPDF($filters, $perPage);
        } catch (\Exception $th) {
            return ResponseHelper::error('Gagal Export PDF: ' . $th->getMessage(), 400);
        }
    }

    // Export Excel Teacher
    public function exportTeacherExcel(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $filters = $request->all();
        try {
            return $this->handler->exportTeacherExcel($filters, $perPage);
        } catch (\Exception $th) {
            return ResponseHelper::error('Gagal Export Excel: ' . $th->getMessage(), 400);
        }
    }

    // Export PDF Teacher
    public function exportTeacherPDF(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $filters = $request->all();
        try {
            return $this->handler->exportTeacherPDF($filters, $perPage);
        } catch (\Exception $th) {
            return ResponseHelper::error('Gagal Export PDF: ' . $th->getMessage(), 400);
        }
    }

    // Export Excel Student
    public function exportStudentExcel(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $filters = $request->all();
        try {
            return $this->handler->exportStudentExcel($filters, $perPage);
        } catch (\Exception $th) {
            return ResponseHelper::error('Gagal Export Excel: ' . $th->getMessage(), 400);
        }
    }

    // Export PDF Student
    public function exportStudentPDF(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $filters = $request->all();
        try {
            return $this->handler->exportStudentPDF($filters, $perPage);
        } catch (\Exception $th) {
            return ResponseHelper::error('Gagal Export PDF: ' . $th->getMessage(), 400);
        }
    }
    // Export Excel Assignment
    public function exportAssignmentExcel(string $id)
    {
        $perPage = request()->get('per_page', 10);
        $filters = request()->all();
        try {
            return $this->handler->exportAssigmentExcel($id, $filters, $perPage);
        } catch (\Exception $th) {
            return ResponseHelper::error('Gagal Export Excel: ' . $th->getMessage(), 400);
        }
    }

    // Export PDF Assignment
    public function exportAssignmentPDF(string $id)
    {
        $perPage = request()->get('per_page', 10);
        $filters = request()->all();
        try {
            return $this->handler->exportAssigmentPDF($id, $filters, $perPage);
        } catch (\Exception $th) {
            return ResponseHelper::error('Gagal Export PDF: ' . $th->getMessage(), 400);
        }
    }
    // Export Excel Assignment
    public function exportDetailAssignmentExcel(string $assignmentId, Request $request)
    {
        $search    = $request->get('search');
        $startDate = $request->get('start_date');
        $endDate   = $request->get('end_date');
        try {
            return $this->handler->exportDetailAssigmentExcel($assignmentId, $search, $startDate, $endDate, );
        } catch (\Exception $th) {
            return ResponseHelper::error('Gagal Export Excel: ' . $th->getMessage(), 400);
        }
    }

    // Export PDF Assignment
    public function exportDetailAssignmentPDF(string $assignmentId, Request $request)
    {
        $search    = $request->get('search');
        $startDate = $request->get('start_date');
        $endDate   = $request->get('end_date');
        try {
            return $this->handler->exportDetailAssigmentPDF($assignmentId, $search, $startDate, $endDate, );
        } catch (\Exception $th) {
            return ResponseHelper::error('Gagal Export PDF: ' . $th->getMessage(), 400);
        }
    }

    // Export PDF Jurnal
    public function exportJurnalPDF(string $id)
    {
        $perPage = request('per_page', 10);
        $filters = [
            'search_journal' => request('search_journal'),
            'start_journal'  => request('start_journal'),
            'end_journal'    => request('end_journal'),
        ];
        try {
            return $this->handler->exportJurnalPDF($id, $perPage, $filters);
        } catch (\Exception $th) {
            return ResponseHelper::error('Gagal Export PDF: ' . $th->getMessage(), 400);
        }
    }
    //export jurnal excel
    public function exportJurnalExcel(string $id)
    {
        $perPage = request('per_page', 10);
        $filters = [
            'search_journal' => request('search_journal'),
            'start_journal'  => request('start_journal'),
            'end_journal'    => request('end_journal'),
        ];
        try {
            return $this->handler->exportJurnalExcel($id, $perPage, $filters);
        } catch (\Exception $th) {
            return ResponseHelper::error('Gagal Export Excel: ' . $th->getMessage(), 400);
        }
    }
    //export absensi pdf
    public function exportAttandancePDF(string $journalId, Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');
        try {
            return $this->handler->exportAttandancePDF($journalId, $search, $status);
        } catch (\Exception $th) {
            return ResponseHelper::error('Gagal Export PDF: ' . $th->getMessage(), 400);
        }
    }
    //export absensi excel
    public function exportAttandanceExcel(string $journalId, Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');
        try {
            return $this->handler->exportAttandanceExcel($journalId, $search, $status);
        } catch (\Exception $th) {
            return ResponseHelper::error('Gagal Export Excel: ' . $th->getMessage(), 400);
        }

    }
    //Export Excel Siswa 
    public function exportListStudentExcel(string $id)
    {
        $perPage = request('per_page', 10);
        $filters = [
            'search_student' => request('search_student'),
        ];
        try {
            return $this->handler->exportListStudentExcel($id, $perPage, $filters);
        } catch (\Exception $th) {
            return ResponseHelper::error('Gagal Export Excel: ' . $th->getMessage(), 400);
        }
    }

    //Export PDF Siswa
    public function exportListStudentPDF(string $id)
    {
        $perPage = request('per_page', 10);
        $filters = [
            'search_student' => request('search_student'),
        ];
        try {
            return $this->handler->exportListStudentPDF($id, $perPage, $filters);
        } catch (\Exception $th) {
            return ResponseHelper::error('Gagal Export PDF: ' . $th->getMessage(), 400);
        }
    }

    public function exportTransactionPDFAdmin(Request $request)
    {
        try {
            $per_page = ($request->per_page ?? 10);

            return $this->handler->exportTransactionPDFAdmin($request->all(), $per_page);
        } catch (\Exception $th) {
            return ResponseHelper::error('Gagal Export PDF: ' . $th->getMessage(), 400);
        }
    }
    public function exportTransactionExcelAdmin(Request $request)
    {
        try {
            return $this->handler->exportTransactionExcelAdmin($request->all());
        } catch (\Exception $th) {
            return ResponseHelper::error('Gagal Export Excel: ' . $th->getMessage(), 400);
        }
    }

    public function exportTransactionPDFSchool(Request $request)
    {
        try {
            $per_page = ($request->per_page ?? 10);
            $page = ($request->page ?? 1);

            return $this->handler->exportTransactionPDFSchool($request, $per_page, $page);
        } catch (\Exception $th) {
            return ResponseHelper::error('Gagal Export PDF: ' . $th->getMessage(), 400);
        }
    }

    public function exportTransactionExcelSchool(Request $request)
    {
        try {
            $per_page = ($request->per_page ?? 10);
            $page = ($request->page ?? 1);

            return $this->handler->exportTransactionExcelSchool($request, $per_page, $page);
        } catch (\Exception $th) {
            return ResponseHelper::error('Gagal Export Excel: ' . $th->getMessage(), 400);
        }
    }
}

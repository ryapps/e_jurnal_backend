<?php
namespace App\Http\Handlers;

use App\Contracts\Repositories\AssignmentRepository;
use App\Contracts\Repositories\ClassroomRepository;
use App\Contracts\Repositories\JournalRepository;
use App\Contracts\Repositories\TransactionRepository;
use App\Contracts\Repositories\User\UserRepository;
use App\Exports\AssigmentExport;
use App\Exports\DetailAssigmentExport;
use App\Exports\DetailJurnalExport;
use App\Exports\JurnalExport;
use App\Exports\ListStudentExport;
use App\Exports\StudentExport;
use App\Exports\TeacherExport;
use App\Exports\TransactionAdmin;
use App\Exports\TransactionSchool;
use App\Exports\UsersExport;
use App\Helpers\FileHelper;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExportHandler
{
    protected $repo;
    protected $classroomRepo;
    protected $assigmentRepo;
    protected $fileHelper;
    protected $JurnalRepo;
    protected $transactionRepo;

    public function __construct(UserRepository $repo, FileHelper $fileHelper, ClassroomRepository $classroomRepo, AssignmentRepository $assigmentRepo, JournalRepository $jurnalRepo, TransactionRepository $transactionRepo)
    {
        $this->repo            = $repo;
        $this->fileHelper      = $fileHelper;
        $this->classroomRepo   = $classroomRepo;
        $this->assigmentRepo   = $assigmentRepo;
        $this->JurnalRepo      = $jurnalRepo;
        $this->transactionRepo = $transactionRepo;

    }

    private function formatUserData($item)
    {
        return [
            'name'    => $item->profile?->name,
            'role'    => $item->roles->pluck('name')->implode(', '),
            'profile' => [
                'is_premium' => $item->profile?->is_premium,
                'created_at' => $item->profile?->created_at,
            ],
        ];
    }

    public function exportUserPDF($filters, $perPage)
    {
        $data = $this->repo->getAll($perPage, $filters)
            ->getCollection()
            ->map(fn($item) => $this->formatUserData($item));

        $filename = 'pengguna';
        return $this->fileHelper->exportPDF('exports.user', [
            'title' => 'Data Pengguna',
            'data'  => $data,
        ], date('Ymd_His') . '_' . $filename . '.pdf');
    }

    public function exportUserExcel($filters, $perPage)
    {
        $data = $this->repo->getAll($perPage, $filters)
            ->getCollection()
            ->map(fn($item) => $this->formatUserData($item))
            ->toArray();

        $filename = 'pengguna';
        return Excel::download(new UsersExport($data), date('Ymd_His') . '_' . $filename . '.xlsx');
    }

    public function exportTeacherPDF($filters, $perPage)
    {
        $data = $this->repo->getTeacher($perPage, $filters)
            ->getCollection()
            ->map(fn($item) => $this->formatUserData($item));

        $filename = 'guru';
        return $this->fileHelper->exportPDF('exports.teacher', [
            'title' => 'Data Guru',
            'data'  => $data,
        ], date('Ymd_His') . '_' . $filename . '.pdf');
    }

    public function exportTeacherExcel($filters, $perPage)
    {
        $data = $this->repo->getTeacher($perPage, $filters)
            ->getCollection()
            ->map(fn($item) => $this->formatUserData($item))
            ->toArray();

        $filename = 'guru';
        return Excel::download(new TeacherExport($data), date('Ymd_His') . '_' . $filename . '.xlsx');
    }

    public function exportStudentPDF($filters, $perPage)
    {
        $data = $this->repo->getStudent($perPage, $filters)
            ->getCollection()
            ->map(fn($item) => $this->formatUserData($item));

        $filename = 'siswa';
        return $this->fileHelper->exportPDF('exports.student', [
            'title' => 'Data Siswa',
            'data'  => $data,
        ], date('Ymd_His') . '_' . $filename . '.pdf');
    }

    public function exportStudentExcel($filters, $perPage)
    {
        $data = $this->repo->getStudent($perPage, $filters)
            ->getCollection()
            ->map(fn($item) => $this->formatUserData($item))
            ->toArray();

        $filename = 'siswa';
        return Excel::download(new StudentExport($data), date('Ymd_His') . '_' . $filename . '.xlsx');
    }

    public function exportAssigmentPDF($id, $filters, $perPage)
    {
        $items = $this->classroomRepo->getAssignmentsPaginate($id, $perPage, $filters)->getCollection();

        $assignments = [];

        foreach ($items as $item) {
            $assignments[] = [
                'name'        => $item->name,
                'description' => $item->description,
                'created_at'  => $item->created_at->format('d-m-Y'),
            ];
        }
        $filename = 'tugas';
        return $this->fileHelper->exportPDF('exports.assigment', [
            'title' => 'Data Tugas',
            'data'  => $assignments,
        ], date('Ymd_His') . '_' . $filename . '.xlsx');
    }

    public function exportAssigmentExcel($id, $filters, $perPage)
    {
        $items = $this->classroomRepo->getAssignmentsPaginate($id, $perPage, $filters)->getCollection();

        $assignments = [];

        foreach ($items as $item) {
            $assignments[] = [
                'name'        => $item->name,
                'description' => $item->description,
                'created_at'  => $item->created_at->format('d-m-Y'),
            ];
        }
        $filename = 'tugas';
        return Excel::download(new AssigmentExport($assignments), date('Ymd_His') . '_' . $filename . '.xlsx');
    }

    public function exportDetailAssigmentPDF($id, $search = null, $startDate = null, $endDate = null)
    {
        $assignment = $this->assigmentRepo->getAssignmentDetail($id, $search, $startDate, $endDate);

        $assignments = [];

        foreach ($assignment->studentAssignments as $item) {
            $assignments[] = [
                'name'            => $item->studentProfile?->name,
                'identity_number' => $item->studentProfile?->identity_number,
                'summitted_at'    => $item->updated_at?->format('d-m-Y'),
                'score'           => $item->mark,
            ];
        }

        $filename = 'detail_tugas';
        return $this->fileHelper->exportPDF('exports.detailAssigment', [
            'title' => 'Detail Tugas',
            'data'  => $assignments,
        ], date('Ymd_His') . $filename . '.pdf');
    }

    public function exportDetailAssigmentExcel(string $assignmentId, ?string $search = null, ?string $startDate = null, ?string $endDate = null)
    {
        $assignment = $this->assigmentRepo->getAssignmentDetail($assignmentId, $search, $startDate, $endDate, );

        $assignments = [];

        foreach ($assignment->studentAssignments as $item) {
            $assignments[] = [
                'name'            => $item->studentProfile?->name,
                'identity_number' => $item->studentProfile?->identity_number,
                'summitted_at'    => $item->updated_at?->format('d-m-Y'),
                'score'           => $item->mark,
            ];
        }
        $filename = 'detail_tugas';
        return Excel::download(new DetailAssigmentExport($assignments), date('Ymd_His') . '_' . $filename . '.xlsx');
    }

    public function exportJurnalPDF(string $id, int $perPage = 10, ?array $filters = null)
    {
        $jurnal = $this->classroomRepo->getJournalsPaginate($id, $perPage, $filters, )->getCollection();

        $journal = [];

        foreach ($jurnal as $item) {
            $journal[] = [
                'title' => $item->title,
                'date'  => $item->created_at?->format('d-m-Y'),
            ];
        }

        $filename = 'jurnal';
        return $this->fileHelper->exportPDF('exports.jurnal', [
            'title' => 'Jurnal',
            'data'  => $jurnal,
        ], date('Ymd_His') . $filename . '.pdf');
    }
    public function exportJurnalExcel(string $id, int $perPage = 10, ?array $filters = null)
    {
        $jurnal = $this->classroomRepo->getJournalsPaginate($id, $perPage, $filters, )->getCollection();

        $journal = [];

        foreach ($jurnal as $item) {
            $journal[] = [
                'title' => $item->title,
                'date'  => $item->created_at?->format('d-m-Y'),
            ];
        }
        $filename = 'jurnal';
        return Excel::download(new JurnalExport($journal), date('Ymd_His') . '_' . $filename . '.xlsx');
    }

    public function exportAttandancePDF($journalId, ?string $search = null, ?string $status = null)
    {
        $jurnal = $this->JurnalRepo->getJournalDetail($journalId, $search, $status);

        $journal = [];

        foreach ($jurnal->attendances as $item) {
            $journal[] = [
                'name'   => $item->profile->name ?? '-',
                'nisn'   => $item->profile->identity_number ?? '-',
                'status' => $item->status ?? '-',
            ];
        }
        $filename = 'Absensi';
        return $this->fileHelper->exportPDF('exports.detailJurnal', [
            'title' => 'Absensi',
            'data'  => $journal,
        ], date('Ymd_His') . $filename . '.pdf');
    }

    public function exportAttandanceExcel($journalId, ?string $search = null, ?string $status = null)
    {
        $jurnal = $this->JurnalRepo->getJournalDetail($journalId, $search, $status);

        $journal = [];

        foreach ($jurnal->attendances as $item) {
            $journal[] = [
                'name'   => $item->profile->name ?? '-',
                'nisn'   => $item->profile->identity_number ?? '-',
                'status' => $item->status ?? '-',
            ];
        }
        $filename = 'absensi';
        return Excel::download(new DetailJurnalExport($journal), date('Ymd_His') . '_' . $filename . '.xlsx');
    }

    public function exportListStudentPDF(string $id, int $perPage = 10, ?array $filters = null)
    {
        $student = $this->classroomRepo->getStudentsPaginate($id, $perPage, $filters, )->getCollection();

        $students = [];

        foreach ($student as $item) {
            $students[] = [
                'name' => $item->profile?->name,
                'nisn' => $item->profile?->identity_number,
            ];
        }

        $filename = 'siswa';
        return $this->fileHelper->exportPDF('exports.listStudent', [
            'title' => 'Data Siswa',
            'data'  => $students,
        ], date('Ymd_His') . $filename . '.pdf');
    }

    public function exportListStudentExcel(string $id, int $perPage = 10, ?array $filters = null)
    {
        $student = $this->classroomRepo->getStudentsPaginate($id, $perPage, $filters, )->getCollection();

        $students = [];

        foreach ($student as $item) {
            $students[] = [
                'name' => $item->profile?->name,
                'nisn' => $item->profile?->identity_number,
            ];
        }
        $filename = 'siswa';
        return Excel::download(new ListStudentExport($students), date('Ymd_His') . '_' . $filename . '.xlsx');
    }

    public function exportTransactionPDFSchool(Request $request, int $pagination = 10, int $page = 1)
    {

        $transaction = $this->transactionRepo->customPaginateV2($request, $pagination, $page);

        $transactions = [];
        foreach ($transaction as $item) {

            $orderItemsData = is_array($item->order_items)
                ? $item->order_items
                : json_decode($item->order_items ?? '[]', true);

            $orderItems = collect($orderItemsData)
                ->pluck('name')
                ->implode(', ') ?: '-';

            $transactions[] = [
                'order_items'  => $orderItems ?: '-',
                'created_at'   => $item->created_at?->format('d-m-Y'),
                'expired_time' => $item->expired_time?->format('d-m-Y'),
                'status'       => $item->status,
            ];
        }

        $filename = 'transaksi';
        return $this->fileHelper->exportPDF('exports.transactionSchool', [
            'title' => 'Transaksi',
            'data'  => $transactions,
        ], date('Ymd_His') . $filename . '.pdf');
    }
    public function exportTransactionExcelSchool(Request $request, int $pagination = 10, int $page = 1)
    {

        $transaction = $this->transactionRepo->customPaginateV2($request, $pagination, $page);

        $transactions = [];
        foreach ($transaction as $item) {
            $orderItemsData = is_array($item->order_items)
                ? $item->order_items
                : json_decode($item->order_items ?? '[]', true);

            $orderItems = collect($orderItemsData)
                ->pluck('name')
                ->implode(', ') ?: '-';

            $transactions[] = [
                'order_items'  => $orderItems ?: '-',
                'created_at'   => $item->created_at?->format('d-m-Y'),
                'expired_time' => $item->expired_time?->format('d-m-Y'),
                'status'       => $item->status,
            ];
        }

        $filename = 'transaksi';
        return Excel::download(new TransactionSchool($transactions), date('Ymd_His') . '_' . $filename . '.xlsx');
    }

    public function exportTransactionPDFAdmin(array $data, int $pagination = 10)
    {

        $transaction = $this->transactionRepo->getWhere($data, $pagination);

        $transactions = [];

        foreach ($transaction as $item) {
            $orderItemsData = is_array($item->order_items)
                ? $item->order_items
                : json_decode($item->order_items ?? '[]', true);

            $orderItems = collect($orderItemsData)
                ->pluck('name')
                ->implode(', ') ?: '-';

            $transactions[] = [
                'customer_name' => $item->customer_name,
                'created_at'    => $item->created_at?->format('d-m-Y'),
                'total_fee'     => $item->total_fee,
                'status'        => $item->status,
                'order_items'   => $orderItems,
            ];
        }

        $filename = 'transaksi';
        return $this->fileHelper->exportPDF('exports.TransactionAdmin', [
            'title' => 'Transaksi',
            'data'  => $transactions,
        ], date('Ymd_His') . $filename . '.pdf');
    }

    public function exportTransactionExcelAdmin(array $data)
    {

        $transaction = $this->transactionRepo->getWhere($data);

        $transactions = [];

        foreach ($transaction as $item) {
            $orderItemsData = is_array($item->order_items)
                ? $item->order_items
                : json_decode($item->order_items ?? '[]', true);

            $orderItems = collect($orderItemsData)
                ->pluck('name')
                ->implode(', ') ?: '-';

            $transactions[] = [
                'customer_name' => $item->customer_name,
                'created_at'    => $item->created_at?->format('d-m-Y'),
                'total_fee'     => $item->total_fee,
                'status'        => $item->status,
                'order_items'   => $orderItems,
            ];
        }
        $filename = 'transaksi';
        return Excel::download(new TransactionAdmin($transactions), date('Ymd_His') . '_' . $filename . '.xlsx');
    }
}

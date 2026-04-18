<?php
namespace App\Http\Controllers;

use App\Contracts\Interfaces\StudentAssignmentInterface;
use App\Helpers\ResponseHelper;
use App\Http\Handlers\StudentAssignmentHandler;
use App\Http\Requests\LinkRequest;
use App\Http\Requests\MarkRequest;
use App\Http\Resources\StudentAssignmentListResource;
use App\Http\Resources\StudentAssignmentResource;

class StudentAssignmentController extends Controller
{
    protected $handler;
    protected $repo;
    public function __construct(StudentAssignmentHandler $handler, StudentAssignmentInterface $repo)
    {
        $this->handler = $handler;
        $this->repo    = $repo;
    }

    //Menambahkan link Tugas
    public function link(LinkRequest $request, string $id)
    {
        $data = $request->validated();
        try {
            $link = $this->handler->addLink($data, $id);
            return ResponseHelper::success($link, 'Link berhasil ditambahkan');
        } catch (\Exception $e) {
            return ResponseHelper::error('Gagal menambahkan link: ' . $e->getMessage(), 400);
        }
    }

    //Mengumpulkan tugas
    public function submit(string $id)
    {
        try {
            $data =$this->handler->submit($id);
            return ResponseHelper::success($data, 'Tugas berhasil dikumpulkan');
        } catch (\Exception $e) {
            return ResponseHelper::error('Gagal mengumpulkan tugas: ' . $e->getMessage(), 400);
        }
    }

    //Menilai tugas
    public function grade(MarkRequest $request, string $id)
    {
        $data = $request->validated();
        try {
            $grade = $this->handler->grade($data, $id);
            return ResponseHelper::success($grade, 'Nilai berhasil ditambahkan');
        } catch (\Exception $e) {
            return ResponseHelper::error('Gagal menambahkan nilai: ' . $e->getMessage(), 400);
        }
    }

    //lihat tugas untuk guru
    public function getAssignment(string $id)
    {
        try {
            $assignment = $this->repo->getAssignment($id);
            return ResponseHelper::success(StudentAssignmentResource::collection($assignment), 'Tugas berhasil diambil', 200);
        } catch (\Exception $e) {
            return ResponseHelper::error('Gagal mengambil tugas: ' . $e->getMessage(), 400);
        }
    }

    //lihat tugas untuk siswa
    public function Assignment()
    {
        try {
            $assignment = $this->repo->Assignment();
            
            return ResponseHelper::success(StudentAssignmentListResource::collection($assignment),'Tugas berhasil diambil',200);

        } catch (\Exception $e) {
            return ResponseHelper::error('Gagal mengambil tugas: ' . $e->getMessage(), 400);
        }
    }

    //Lihat data detail untuk student assignment
     public function studentAssignmentDetail(string $id)
    {
        try {
            $data = $this->handler->handleDetailAssignment($id);

            return ResponseHelper::success(new StudentAssignmentResource($data), 'Berhasil Mengambil data student assignment', 200);
        } catch (\Throwable $th) {
            return ResponseHelper::error(null, 'Gagal mengambil data student assignment'. $th->getMessage(),  400);
    }
    }
}

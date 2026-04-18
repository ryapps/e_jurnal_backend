<?php
namespace App\Http\Controllers;

use App\Contracts\Interfaces\DashboardAdminInterface;
use App\Helpers\ResponseHelper;
use App\Http\Handlers\DashboardAdminHandler;
use App\Http\Resources\DashboardResource;
use App\Http\Resources\DashboardTeacherResource;

class DashboardAdminController extends Controller
{

    protected DashboardAdminHandler $handler;
    protected DashboardAdminInterface $repo;

    public function __construct(DashboardAdminHandler $handler, DashboardAdminInterface $repo)
    {
        $this->handler = $handler;
        $this->repo    = $repo;
    }

    // Hitung Total Data  Dashboard Admin
    public function dataDashboard()
    {
        $filters = request()->only([
            'year',
            'date_from',
            'date_to'
        ]);
        try {
            $data = $this->handler->getDashboardData($filters);
            return ResponseHelper::success($data, 'Berhasil mengambil data dashboard', 200);
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal memuat data Dashboard: ' . $th->getMessage(), 400);
        }
    }

    // Total Lesson,Reminder,Notes,Assignment  Dashboard Student
    public function dashboardStudent()
    {
        try {
            $data = $this->repo->Count();
            return ResponseHelper::success(new DashboardResource($data), 'Berhasil mengambil data dashboard', 200);
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal memuat data Dashboard: ' . $th->getMessage(), 400);
        }
    }

    // Total Class,Reminder,Notes,Assignment  Dashboard Teacher
    public function dashboardTeacher()
    {
        try {
            $data = $this->repo->dashboard();
            return ResponseHelper::success(new DashboardTeacherResource($data), 'Berhasil mengambil data dashboard', 200);
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal memuat data Dashboard: ' . $th->getMessage(), 400);
        }
    }


}

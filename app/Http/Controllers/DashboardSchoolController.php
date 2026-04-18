<?php
namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Handlers\DashboardSchoolHandler;

class DashboardSchoolController extends Controller
{
    protected DashboardSchoolHandler $handler;

    public function __construct(DashboardSchoolHandler $handler)
    {
        $this->handler = $handler;
    }

    public function dataDashboard()
    {
        $filters = request()->only(
            'date_from',
            'date_to',
        );
        try {
            $data = $this->handler->getDashboardData($filters);
            return ResponseHelper::success(
                $data,
                'Berhasil mengambil data dashboard',
                200
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(
                'Gagal memuat data dashboard: ' . $th->getMessage(),
                400
            );
        }
    }
}

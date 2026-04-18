<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\ResponseHelper;
use Illuminate\Http\JsonResponse;
use App\Contracts\Interfaces\StatisticAttendanceInterface;
use App\Http\Resources\StatisticAttendanceResource;

class StatisticAttendanceController extends Controller
{
    public function __construct(
        protected StatisticAttendanceInterface $repo
    ){}

    public function getStatisticAttendance(Request $request): JsonResponse
    {
        try {
            $filters = $request->only('classroom_id', 'month', 'year');
            $data = $this->repo->getStats($filters); 

            return ResponseHelper::success( new StatisticAttendanceResource((object)$data), 'Berhasil mengambil statistik');
        } catch (\Throwable $e) {
            return ResponseHelper::error('Gagal mengambil statistik. ' . $e->getMessage(), 400);
        }
    }
}

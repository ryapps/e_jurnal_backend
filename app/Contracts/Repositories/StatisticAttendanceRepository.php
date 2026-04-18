<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\StatisticAttendanceInterface;
use App\Models\Attendance;

class StatisticAttendanceRepository implements StatisticAttendanceInterface
{
    protected Attendance $model;

    public function __construct(Attendance $attendance)
    {
        $this->model = $attendance;
    }

    public function getStats(array $filters): array
    {
        $classroomId = $filters['classroom_id'];
        $month       = $filters['month'] ?? now()->month;
        $year        = $filters['year'] ?? now()->year;

        $query = $this->model->query()
            ->whereHas('journal', fn($q) => $q->where('classroom_id', $classroomId))
            ->when($month, fn($q) => $q->whereMonth('created_at', $month))
            ->when($year, fn($q) => $q->whereYear('created_at', $year));

        return [
            'classroom_id' => $classroomId, 
            'month'        => $month,
            'year'         => $year,
            'present'      => (clone $query)->where('status', 'present')->count(),
            'permit'       => (clone $query)->where('status', 'permit')->count(),
            'sick'         => (clone $query)->where('status', 'sick')->count(),
            'alpha'        => (clone $query)->where('status', 'alpha')->count(),
        ];
    }
}

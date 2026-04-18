<?php

namespace App\Http\Handlers;

use App\Contracts\Interfaces\DashboardSchoolInterface;

class DashboardSchoolHandler
{
    public function __construct(
        private DashboardSchoolInterface $dashboardRepo
    ) {}

    public function getDashboardData(array $filters = []): array
    {
        return [
            'summary'            => $this->dashboardRepo->getSummary($filters),
            'chart_students'     => $this->formatStudentsPerLesson(),
            'chart_teachers'     => $this->dashboardRepo->getTeacherCountsByYear(),
            'chart_transactions' => $this->dashboardRepo->getTransactionCountsByYear(),
            'latest_teachers'    => $this->formatLatestTeachers(),
        ];
    }

    private function formatStudentsPerLesson(): array
    {
        return $this->dashboardRepo->getStudentsPerLesson()
            ->map(fn ($lesson) => [
                'lesson'         => $lesson->name,
                'total_students' => $lesson->classroom?->students->count() ?? 0,
            ])
            ->toArray();
    }

    private function formatLatestTeachers(): array
    {
        return $this->dashboardRepo->getLatestTeachers()
            ->map(fn ($user) => [
                'name'      => $user->profile->name ?? '-',
                'photo'     => $user->profile->photo ?? null,
                'joined_at' => $user->created_at->format('d F Y'),
            ])
            ->toArray();
    }
}

<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\DashboardSchoolInterface;
use App\Helpers\QueryFilterHelper;
use App\Models\Classroom;
use App\Models\Journal;
use App\Models\Lesson;
use App\Models\Transaction;
use App\Models\User;

class DashboardSchoolRepository implements DashboardSchoolInterface
{
    protected Classroom $classroom;
    protected User $user;
    protected Lesson $lesson;
    protected Journal $journal;
    protected Transaction $transaction;

    public function __construct(
        Classroom $classroom,
        User $user,
        Lesson $lesson,
        Journal $journal,
        Transaction $transaction
    ) {
        $this->classroom   = $classroom;
        $this->user        = $user;
        $this->lesson      = $lesson;
        $this->journal     = $journal;
        $this->transaction = $transaction;
    }

    // summary
    public function getSummary(array $filters = []): array
    {
        return [
            'total_classrooms' => $this->countByQuery($this->classroom->query(), $filters), 
            'total_teachers'   => $this->countByQuery($this->user->query()->role('teacher'), $filters), 
            'total_students'   => $this->countByQuery($this->user->query()->role('student'), $filters), 
            'total_journals'   => $this->countByQuery($this->journal->query(), $filters), 
        ];
    }
        private function countByQuery($query, array $filters): int
    {
        QueryFilterHelper::applyFilters($query, $filters);
        return $query->count();
    }

    // chart students
    public function getStudentsPerLesson()
    {
        return $this->lesson->with('classroom.students')->get();
    }

    // GURU PER TAHUN
    public function getTeacherCountsByYear(int $start = 2019): array
    {
        $end   = now()->year;
        $years = range($start, $end);

        return array_map(function ($year) {
            return [
                'year'           => $year,
                'new_teachers'   => $this->user->role('teacher')->whereYear('created_at', $year)->count(),
                'total_teachers' => $this->user->role('teacher')->whereYear('created_at', '<=', $year)->count(),
            ];
        }, $years);
    }

    // TRANSAKSI PER TAHUN
    public function getTransactionCountsByYear(int $start = 2020): array
    {
        $end   = now()->year + 1;
        $years = range($start, $end);

        return array_map(function ($year) {
            return [
                'year'               => $year,
                'total_transactions' => $this->transaction->whereYear('created_at', $year)->count(),
            ];
        }, $years);
    }

    //GURU TERBARU
    public function getLatestTeachers(int $limit = 5)
    {
        return $this->user
            ->role('teacher')
            ->with('profile')
            ->orderBy('created_at', 'DESC')
            ->take($limit)
            ->get();
    }
}

<?php
namespace App\Http\Handlers;

use App\Contracts\Repositories\DashboardAdminRepository;

class DashboardAdminHandler
{
    protected $repo;

    public function __construct(DashboardAdminRepository $repo)
    {
        $this->repo = $repo;
    }


    public function getDashboardData(array $filters = [])
    {
        return [
                'countData'      => $this->repo->countData($filters),
                'chart_teacher'     => $this->repo->chartTeacher(),
                'chart_transactions' => $this->repo->chartTransaction(),
                'chart_users'        => $this->repo->chartUsers(),
                'monthly_visitor'        => $this->repo->monthlyVisitors(),
                'count_student_by_year'        => $this->repo->countStudentByYear(),        
                'popular_applications'        => $this->repo->TotalApplication(),        ];
    }
}

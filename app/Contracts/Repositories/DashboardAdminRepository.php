<?php
namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\DashboardAdminInterface;
use App\Helpers\QueryFilterHelper;
use App\Models\Application;
use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\Testimonial;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Visit;

class DashboardAdminRepository implements DashboardAdminInterface
{
    protected $user;
    protected $visit;
    protected $transaction;
    protected $application;
    protected $classroom;
    protected $testimonial;
    protected $assignment;

    public function __construct(User $user, Visit $visit, Transaction $transaction, Application $application, Classroom $classroom, Testimonial $testimonial, Assignment $assignment)
    {
        $this->user = $user;
        $this->visit = $visit;
        $this->transaction = $transaction;
        $this->application = $application;
        $this->classroom = $classroom;
        $this->testimonial = $testimonial;
        $this->assignment  = $assignment;
    }

    //Total Application ,Total User, Total Testimonials, Total Visitor
    public function countData(array $filters = []): array
    {
        return [
            'total_users'        => $this->countByQuery($this->user->query(), $filters),
            'total_student'      => $this->countByQuery(
                $this->user->query()->role('student'),
                $filters
            ),
            'total_applications' => $this->countByQuery($this->application->query(), $filters),
            'total_testimonials' => $this->countByQuery($this->testimonial::query(), $filters),
            'total_visitor'      => $this->countByQuery($this->visit->query(), $filters),
        ];
    }

    private function countByQuery($query, array $filters): int
    {
        QueryFilterHelper::applyFilters($query, $filters);
        return $query->count();
    }

    //chart teacher Per years
    public function chartTeacher(): array
    {
        $startYear = 2019;
        $endYear   = now()->year;

        $years = range($startYear, $endYear);

        return array_map(function ($year) {

            $count = $this->user->role('teacher')
                ->whereYear('created_at', $year)
                ->count();

            return [
                'year'           => $year,
                'total_teachers' => $count,
                'new_teachers'   => $count,
            ];
        }, $years);
    }

    //chart transaction Per years
    public function chartTransaction(): array
    {
        $startYear = 2020;
        $endYear   = now()->year + 1;

        $years = range($startYear, $endYear);
        $data  = [];
        foreach ($years as $year) {
            $data[$year] = $this->transaction::whereYear('created_at', $year)->count();
        }
        return $data;
    }

    //chart Users Per days
    public function chartUsers(): array
    {
        $startOfWeek = now()->startOfWeek();
        $daysRange   = range(0, 6);

        $data = [];

        foreach ($daysRange as $i) {
            $day                     = $startOfWeek->copy()->addDays($i);
            $data[$day->format('l')] = $this->user->whereDate('created_at', $day)->count();
        }

        return $data;
    }

    //chart Visitors Per months
    public function monthlyVisitors(array $years = []): array
    {
        if (empty($years)) {
            $years = [now()->year - 1, now()->year];
        }
        $result = [];
        foreach ($years as $year) {
            $result[$year] = collect(range(1, 12))->mapWithKeys(function ($month) use ($year) {
                $total = $this->visit->whereYear('created_at', $year)
                    ->whereMonth('created_at', $month)
                    ->count('ip_address');
                return [date('M', mktime(0, 0, 0, $month, 1)) => $total];
            })->toArray();
        }
        return $result;
    }

    //chart student This Year & Last Year
    public function countStudentByYear(): array
    {
        $currentYear = now()->year;
        $lastYear    = $currentYear - 1;

        return [
            $lastYear    => $this->user::role('student')
                ->whereYear('created_at', $lastYear)
                ->count(),

            $currentYear => $this->user::role('student')
                ->whereYear('created_at', $currentYear)
                ->count(),
        ];
    }

    // Applicationn
    public function TotalApplication()
    {
        $totalUsers   = $this->user->count();
        $applications = $this->application::select('name', 'image')
            ->whereNull('deleted_at')
            ->get()
            ->map(function ($app) use ($totalUsers) {
                return [
                    'name'        => $app->name,
                    'image'       => $app->image,
                    'total_users' => $totalUsers,
                ];
            });

        return $applications;
    }

    // Hitung Total Lesson ,Reminder, Notes , Assignment
    public function Count()
    {
        $user = auth()->user();

        $profile = $user->profile()->withCount([
            'lessonStudent as lessons_count',
            'reminders',
            'notes',
        ])->first();

       $profile->assignments_count = Assignment::whereIn('lesson_id', function($query) use ($profile) {
       $query->select('lesson_id')
          ->from('lesson_students')
          ->where('profile_id', $profile->id);
          })->count();


        return $profile;
    }
    

    //Total Class,Reminder,Notes,Assignment 
    public function dashboard()
    {
        $user = auth()->user();

        $profile = $user->profile()->withCount([
            'classrooms',
            'reminders',
            'notes',
        ])->first();

        $profile->assignments_count = $this->assignment->whereHas('lesson.classroom', function ($q) use ($profile) {
            $q->where('profile_id', $profile->id);
        })->count();

        return $profile;
    }
}

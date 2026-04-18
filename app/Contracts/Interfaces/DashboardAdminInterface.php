<?php
namespace App\Contracts\Interfaces;

interface DashboardAdminInterface
{
    public function countData(): array;
    public function chartTeacher(): array;
    public function chartTransaction(): array;
    public function chartUsers(): array;
    public function monthlyVisitors(array $years = []): array;
    public function Count();
    public function dashboard();
}

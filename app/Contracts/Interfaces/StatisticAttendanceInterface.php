<?php

namespace App\Contracts\Interfaces;

interface StatisticAttendanceInterface
{
    public function getStats(array $filters): array;
}

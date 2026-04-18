<?php

namespace App\Contracts\Interfaces\Reminder;

interface GetReminderCountByUser
{
    public function getReminderCountByUser(mixed $userId): int;
}
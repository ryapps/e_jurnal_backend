<?php

namespace App\Contracts\Interfaces;

use App\Contracts\Interfaces\Eloquent\DeleteInterface;
use App\Contracts\Interfaces\Eloquent\ShowInterface;
use App\Contracts\Interfaces\Eloquent\StoreInterface;
use App\Contracts\Interfaces\Eloquent\UpdateInterface;
use App\Contracts\Interfaces\Reminder\GetReminderByUserInterface;
use App\Contracts\Interfaces\Reminder\GetReminderCountByUser;

interface ReminderInterface extends GetReminderByUserInterface, GetReminderCountByUser, StoreInterface, UpdateInterface, DeleteInterface, ShowInterface
{
}

<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\AssignmentReminderService;

class SendAssignmentReminders extends Command
{
    protected $signature = 'assignments:send-reminders';
    protected $description = 'Send FCM notifications for assignment deadlines';

    protected $reminderService;

    public function __construct(AssignmentReminderService $reminderService)
    {
        parent::__construct();
        $this->reminderService = $reminderService;
    }

    public function handle()
    {
        $this->info('Starting assignment reminders...');

        // Kirim reminder 2 hari sebelum deadline
        $this->info('Sending 2-days reminders...');
        $this->reminderService->sendTwoDaysReminder();

        // Kirim reminder 1 hari sebelum deadline
        $this->info('Sending 1-day reminders...');
        $this->reminderService->sendOneDayReminder();

        $this->info('Assignment reminders sent successfully!');
    }
}
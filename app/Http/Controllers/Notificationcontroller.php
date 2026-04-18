<?php
namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Services\AssignmentReminderService;

class Notificationcontroller extends Controller
{

    protected $reminderService;

    public function __construct(AssignmentReminderService $reminderService)
    {
        $this->reminderService = $reminderService;
    }

//  Kirim notifikasi Untuk test
    public function testReminders()
    {
        try {
            $this->reminderService->sendTwoDaysReminder();
            $this->reminderService->sendOneDayReminder();
            return ResponseHelper::success(null, 'Berhasil mengirim notifikasi');
        } catch (\Exception $e) {
            return ResponseHelper::error('Gagal mengirim notifikasi: ' . $e->getMessage());
        }
    }
}

<?php

namespace App\Services;

use App\Models\Assignment;
use App\Models\StudentAssignment;
use App\Services\FCMService;
use Illuminate\Support\Facades\Log;
use App\Contracts\Interfaces\AssignmentInterface;
use App\Contracts\Interfaces\StudentAssignmentInterface;
use App\Contracts\Interfaces\NotificationLogInterface;

class AssignmentReminderService
{
    protected $fcmService;
    protected $assignmentRepository;
    protected $studentAssignment;
    protected $notificationLogRepo;

    public function __construct(FCMService $fcmService, AssignmentInterface $assignmentRepository, StudentAssignmentInterface $studentAssignment, NotificationLogInterface $notificationLogRepo)
    {
        $this->fcmService = $fcmService;
        $this->assignmentRepository = $assignmentRepository;
        $this->notificationLogRepo = $notificationLogRepo;
        $this->studentAssignment = $studentAssignment;
    }


    //Kirim reminder untuk tugas yang deadline 2 hari lagi
    
    public function sendTwoDaysReminder()
    {
        $assignments = collect($this->assignmentRepository->deadlineInDays(2));

        Log::info("Found {$assignments->count()} assignments with 2 days deadline");

        foreach ($assignments as $assignment) {
            $this->sendReminderForAssignment($assignment, '2_days');
        }
    }


    //Kirim reminder untuk tugas yang deadline 1 hari lagi

    public function sendOneDayReminder()
    {
        $assignments = collect($this->assignmentRepository->deadlineInDays(1));

        Log::info("Found {$assignments->count()} assignments with 1 day deadline");

        foreach ($assignments as $assignment) {
            $this->sendReminderForAssignment($assignment, '1_day');
        }
    }

    protected function sendReminderForAssignment($assignment, string $notificationType)
    {
        Log::info("Processing assignment", [
            'assignment_id' => $assignment->id,
            'assignment_name' => $assignment->name,
            'notification_type' => $notificationType
        ]);

        // Ambil siswa yang belum selesai dan punya FCM token
        $students = $this->studentAssignment->getStudentsWithFcmToken($assignment->id);

        Log::info("Assignment '{$assignment->name}' - {$students->count()} students not completed with FCM token");

        if ($students->isEmpty()) {
            Log::warning("No students to notify for assignment {$assignment->id}");
            return;
        }

        foreach ($students as $student) {
            try {
                Log::info("Processing student", [
                    'student_id' => $student->id,
                    'student_name' => $student->name ?? 'N/A',
                ]);

                if ($this->notificationLogRepo->hasBeenSent(
                    $student->id,
                    $assignment->id,
                    $notificationType
                )) {
                    continue;
                }

                // pesan
                $daysText = $notificationType === '2_days' ? '2 hari' : '1 hari';
                $title = "REMINDER";
                $body = "Tugas '{$assignment->name}' Batas Pengumpulan Tinggal {$daysText}! Segera kumpulkan tugas";

                Log::info("Sending notification to student {$student->id}");

                // Kirim notifikasi menggunakan FCM Service
                $result = $this->fcmService->sendToDevice(
                    $student->fcm_token,
                    $title,
                    $body,
                    [
                        'assignment_id' => $assignment->id,
                        'deadline' => $assignment->due_date->toISOString(),
                        'type' => 'assignment_reminder',
                        'days_left' => $notificationType === '2_days' ? '2' : '1',
                    ]
                );

                // Simpan log notifikasi
                $this->notificationLogRepo->create([
                    'user_id' => $student->id,
                    'assignment_id' => $assignment->id,
                    'notification_type' => $notificationType,
                    'is_sent' => $result['success'],
                    'error_message' => $result['success'] ? null : $result['message'],
                ]);

                if ($result['success']) {
                    Log::info("Notification sent successfully to student {$student->id}");
                } else {
                    Log::error("Failed to send notification: {$result['message']}");
                }
            } catch (\Exception $e) {
                Log::error("Error in sendReminderForAssignment", [
                    'student_id' => $student->id,
                    'assignment_id' => $assignment->id,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
                continue;
            }
        }
    }
}
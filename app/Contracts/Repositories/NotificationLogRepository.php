<?php

namespace App\Contracts\Repositories;

use App\Models\NotificationLog;
use App\Contracts\Interfaces\NotificationLogInterface;

class NotificationLogRepository implements NotificationLogInterface
{
    protected $model;

    public function __construct(NotificationLog $model)
    {
        $this->model = $model;
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function hasBeenSent(string $userId, string $assignmentId, string $notificationType): bool
    {
        return $this->model
            ->where('user_id', $userId)
            ->where('assignment_id', $assignmentId)
            ->where('notification_type', $notificationType)
            ->where('is_sent', true)
            ->exists();
    }
}

<?php

namespace App\Contracts\Interfaces;

interface NotificationLogInterface
{
    public function create(array $data);
    public function hasBeenSent(string $userId, string $assignmentId, string $notificationType): bool;
}
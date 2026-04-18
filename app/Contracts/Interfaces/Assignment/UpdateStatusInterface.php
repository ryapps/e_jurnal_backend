<?php

namespace App\Contracts\Interfaces\Assignment;

interface UpdateStatusInterface
{
    public function updateStatus(mixed $id, string $data): mixed;
}

<?php

namespace App\Contracts\Interfaces\Notes;

interface GetNoteByUserInterface
{
    public function getNoteByUser(mixed $userId): mixed;
}

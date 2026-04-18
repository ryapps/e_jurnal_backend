<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\ClassroomStudentInterface;
use App\Models\ClassroomStudent;
use Illuminate\Http\Request;

class ClassroomStudentRepository extends BaseRepository implements ClassroomStudentInterface
{
    public function __construct(ClassroomStudent $model)
    {
        $this->model = $model;
    }

    /**
     * Store a new classroom
     */
    public function store(array $data): mixed
    {
        return $this->model->updateOrCreate($data);
    }

}

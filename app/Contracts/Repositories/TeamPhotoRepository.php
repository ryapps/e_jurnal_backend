<?php
namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\TeamPhotoInterface;
use App\Models\TeamPhoto;

class TeamPhotoRepository implements TeamPhotoInterface
{
    protected $model;

    public function __construct(TeamPhoto $model)
    {
        $this->model = $model;
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(string $id, array $data)
    {
        $photo = $this->model->find($id);

        $photo->update($data);

        return $photo;
    }

    public function updateOrCreate(array $where, array $data)
    {
        return TeamPhoto::updateOrCreate($where, $data);
    }
}

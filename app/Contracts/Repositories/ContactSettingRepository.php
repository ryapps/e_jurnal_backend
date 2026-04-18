<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\ContactSettingInterface;
use App\Models\ContactSetting;

class ContactSettingRepository implements ContactSettingInterface
{
    protected $model;

    public function __construct(ContactSetting $contactSetting)
    {
        $this->model = $contactSetting;
    }

    public function getAll()
    {
        return $this->model->all();
    }

    public function paginate(int $perPage = 10)
    {
        return $this->model->paginate($perPage);
    }

    public function getById(string $id): ?ContactSetting
    {
        return $this->model->find($id);
    }

    public function create(array $data): ContactSetting
    {
        return $this->model->create($data);
    }

    public function update(string $id, array $data): ?ContactSetting
    {
        $contactSetting = $this->model->find($id);

        if (!$contactSetting) {
            return null;
        }

        $contactSetting->fill($data);
        $contactSetting->save();

        return $contactSetting->refresh();
    }

    public function delete(string $id): bool
    {
        $contactSetting = $this->model->find($id);

        if (!$contactSetting) {
            return false;
        }

        return $contactSetting->delete();
    }
}

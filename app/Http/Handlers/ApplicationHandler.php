<?php

namespace App\Http\Handlers;

use App\Contracts\Interfaces\ApplicationInterface;
use App\Helpers\UploadHelper;
use App\Models\Application;
use Illuminate\Http\UploadedFile;

class ApplicationHandler
{
    protected ApplicationInterface $applicationRepository;

    public function __construct(ApplicationInterface $applicationRepository)
    {
        $this->applicationRepository = $applicationRepository;
    }

    public function handleCreate(array $data, string $section_id): Application
    {
        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $data['image'] = UploadHelper::uploadImage($data['image'], 'applications');
        }
        $data['section_id'] = $section_id;

        return $this->applicationRepository->create($data);
    }

    public function handleUpdate(array $data, string $section_id, string $id): ?Application
    {
        $application = $this->applicationRepository->getBySectionAndId($section_id, $id);
        if (!$application) {
            throw new \Exception("Application tidak ditemukan untuk section_id=$section_id dan id=$id");
        }

        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            if ($application->image) {
                UploadHelper::deleteFile($application->image);
            }
            $data['image'] = UploadHelper::uploadImage($data['image'], 'applications');
        } else {
            unset($data['image']);
        }

        return $this->applicationRepository->update($section_id, $id, $data);
    }

    public function handleDelete(string $section_id, string $id): bool
    {
        $application = $this->applicationRepository->getBySectionAndId($section_id, $id);
        if (!$application) {
            return false;
        }

        if ($application->image) {
            UploadHelper::deleteFile($application->image);
        }

        return $this->applicationRepository->delete($id);
    }
}

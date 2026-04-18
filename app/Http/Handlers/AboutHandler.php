<?php

namespace App\Http\Handlers;

use App\Contracts\Interfaces\AboutInterface;
use App\Helpers\UploadHelper;
use App\Models\About;
use Illuminate\Http\UploadedFile;

class AboutHandler
{
    protected AboutInterface $aboutRepository;

    public function __construct(AboutInterface $aboutRepository)
    {
        $this->aboutRepository = $aboutRepository;
    }

    public function handleCreate(array $data, string $section_id): About
    {
        if (isset($data['image_about_us']) && $data['image_about_us'] instanceof UploadedFile) {
            $data['image_about_us'] = UploadHelper::uploadImage($data['image_about_us'], 'abouts');
        }

        if (isset($data['image_story_us']) && $data['image_story_us'] instanceof UploadedFile) {
            $data['image_story_us'] = UploadHelper::uploadImage($data['image_story_us'], 'abouts');
        }

        $data['section_id'] = $section_id;

        return $this->aboutRepository->create($data);
    }

    public function handleUpdate(array $data, string $section_id, string $id): ?About
    {
        $about = $this->aboutRepository->getBySectionAndId($section_id, $id);
        if (!$about) {
            throw new \Exception("About tidak ditemukan untuk section_id=$section_id dan id=$id");
        }

        if (isset($data['image_about_us']) && $data['image_about_us'] instanceof UploadedFile) {
            if ($about->image_about_us) {
                UploadHelper::deleteFile($about->image_about_us);
            }
            $data['image_about_us'] = UploadHelper::uploadImage($data['image_about_us'], 'abouts');
        } else {
            unset($data['image_about_us']);
        }

        if (isset($data['image_story_us']) && $data['image_story_us'] instanceof UploadedFile) {
            if ($about->image_story_us) {
                UploadHelper::deleteFile($about->image_story_us);
            }
            $data['image_story_us'] = UploadHelper::uploadImage($data['image_story_us'], 'abouts');
        } else {
            unset($data['image_story_us']);
        }

        return $this->aboutRepository->update($section_id, $id, $data);
    }

    public function handleDelete(string $section_id, string $id): bool
    {
        $about = $this->aboutRepository->getBySectionAndId($section_id, $id);
        if (!$about) {
            return false;
        }

        UploadHelper::deleteFile($about->image_about_us);
        UploadHelper::deleteFile($about->image_story_us);

        return $this->aboutRepository->delete($id);
    }
}

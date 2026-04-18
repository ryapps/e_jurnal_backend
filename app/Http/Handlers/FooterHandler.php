<?php

namespace App\Http\Handlers;

use App\Contracts\Interfaces\FooterInterface;
use App\Helpers\UploadHelper;
use App\Models\Footer;
use Illuminate\Http\UploadedFile;

class FooterHandler
{
    protected FooterInterface $footerRepository;

    public function __construct(FooterInterface $footerRepository)
    {
        $this->footerRepository = $footerRepository;
    }

    public function handleCreate(array $data, string $section_id): Footer
    {
        if (isset($data['logo']) && $data['logo'] instanceof UploadedFile) {
            $data['logo'] = UploadHelper::uploadImage($data['logo'], 'footers');
        }

        $data['section_id'] = $section_id;

        return $this->footerRepository->create($data);
    }

    public function handleUpdate(array $data, string $section_id, string $id): ?Footer
    {
        $footer = $this->footerRepository->getBySectionAndId($section_id, $id);
        if (!$footer) {
            throw new \Exception("Footer tidak ditemukan untuk section_id=$section_id dan id=$id");
        }

        if (isset($data['logo']) && $data['logo'] instanceof UploadedFile) {
            if ($footer->logo) {
                UploadHelper::deleteFile($footer->logo);
            }
            $data['logo'] = UploadHelper::uploadImage($data['logo'], 'footers');
        } else {
            unset($data['logo']);
        }

        return $this->footerRepository->update($section_id, $id, $data);
    }

    public function handleDelete(string $section_id, string $id): bool
    {
        $footer = $this->footerRepository->getBySectionAndId($section_id, $id);
        if (!$footer) {
            return false;
        }

        if ($footer->logo) {
            UploadHelper::deleteFile($footer->logo);
        }

        return $this->footerRepository->delete($id);
    }
}

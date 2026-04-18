<?php

namespace App\Http\Handlers;

use App\Contracts\Interfaces\BannerInterface;
use App\Helpers\UploadHelper;
use App\Models\Banner;
use Illuminate\Http\UploadedFile;

class BannerHandler
{
    protected BannerInterface $bannerRepository;

    public function __construct(BannerInterface $bannerRepository)
    {
        $this->bannerRepository = $bannerRepository;
    }

    public function handleCreate(array $data, string $section_id): Banner
    {
        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            // Simpan ke storage/app/public/banners/...
            $data['image'] = UploadHelper::uploadImage($data['image'], 'banners', 'public');
        }

        $data['section_id'] = $section_id;

        return $this->bannerRepository->create($data);
    }

    public function handleUpdate(array $data, string $section_id, string $id): ?Banner
    {
        $banner = $this->bannerRepository->getBySectionAndId($section_id, $id);
        if (!$banner) {
            throw new \Exception("Banner tidak ditemukan untuk section_id=$section_id dan id=$id");
        }

        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            if ($banner->image) {
                UploadHelper::deleteFile($banner->image);
            }
            // Simpan ke storage/app/public/banners/
            $data['image'] = UploadHelper::uploadImage($data['image'], 'banners', 'public');
        } else {
            unset($data['image']);
        }

        return $this->bannerRepository->update($section_id, $id, $data);
    }

    public function handleDelete(string $section_id, string $id): bool
    {
        $banner = $this->bannerRepository->getBySectionAndId($section_id, $id);
        if (!$banner) {
            return false;
        }

        UploadHelper::deleteFile($banner->image);
        return $this->bannerRepository->delete($id);
    }
}

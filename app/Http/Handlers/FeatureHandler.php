<?php

namespace App\Http\Handlers;

use App\Contracts\Interfaces\FeatureInterface;
use App\Helpers\UploadHelper;
use App\Models\Feature;
use Illuminate\Http\UploadedFile;

class FeatureHandler
{
    protected FeatureInterface $featureRepository;

    public function __construct(FeatureInterface $featureRepository)
    {
        $this->featureRepository = $featureRepository;
    }

    public function handleCreate(array $data): Feature
    {
        if (isset($data['feature_image']) && $data['feature_image'] instanceof UploadedFile) {
            $data['feature_image'] = UploadHelper::uploadImage($data['feature_image'], 'features/images');
        }

        if (isset($data['icon_image']) && $data['icon_image'] instanceof UploadedFile) {
            $data['icon_image'] = UploadHelper::uploadImage($data['icon_image'], 'features/icons');
        }

        return $this->featureRepository->create($data);
    }

    public function handleUpdate(array $data, string $id): ?Feature
    {
        $feature = $this->featureRepository->getById($id);
        if (!$feature) {
            return null;
        }

        if (isset($data['feature_image']) && $data['feature_image'] instanceof UploadedFile) {
            UploadHelper::deleteFile($feature->feature_image);
            $data['feature_image'] = UploadHelper::uploadImage($data['feature_image'], 'features/images');
        }

        if (isset($data['icon_image']) && $data['icon_image'] instanceof UploadedFile) {
            UploadHelper::deleteFile($feature->icon_image);
            $data['icon_image'] = UploadHelper::uploadImage($data['icon_image'], 'features/icons');
        }

        return $this->featureRepository->update($id, $data);
    }

    public function handleDelete(string $id): bool
    {
        $feature = $this->featureRepository->getById($id);
        if (!$feature) {
            return false;
        }

        UploadHelper::deleteFile($feature->feature_image);
        UploadHelper::deleteFile($feature->icon_image);

        return $this->featureRepository->delete($id);
    }
}

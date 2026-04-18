<?php
namespace App\Http\Handlers;

use App\Contracts\Interfaces\SponsorInterface;
use App\Contracts\Repositories\SponsorImageRepository;
use App\Contracts\Repositories\SponsorRepository;
use App\Helpers\UploadHelper;
use App\Models\Sponsor;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class SponsorHandler
{
    protected SponsorRepository $sponsorRepository;
    protected SponsorImageRepository $sponsorImageRepository;

    public function __construct(SponsorInterface $sponsorRepository, SponsorImageRepository $sponsorImageRepository)
    {
        $this->sponsorRepository      = $sponsorRepository;
        $this->sponsorImageRepository = $sponsorImageRepository;
    }

    public function handleCreate(array $data, string $section_id): ?Sponsor
    {
        return DB::transaction(function () use ($data, $section_id) {

            $sponsor = $this->sponsorRepository->create([
                'section_id'  => $section_id,
                'description' => $data['description'] ?? null,
            ]);
            if (! empty($data['image'])) {
                foreach ($data['image'] as $file) {
                    if ($file instanceof UploadedFile) {
                        $path = UploadHelper::uploadImage($file, 'sponsors');
                        $this->sponsorImageRepository->create([
                            'sponsor_id' => $sponsor->id,
                            'image'      => $path,
                        ]);
                    }
                }
            }
            return $sponsor->load('sponsorImage', 'section');
        });
    }
  public function handleUpdate(array $data, string $section_id, string $id): ?Sponsor
{
    return DB::transaction(function () use ($data, $section_id, $id) {

        $sponsor = $this->sponsorRepository->getBySectionAndId($section_id, $id);
        if (! $sponsor) {
            throw new \Exception("Sponsor tidak ditemukan");
        }

        $sponsor->update([
            'description' => $data['description'] ?? $sponsor->description,
        ]);

        $oldImages = $sponsor->sponsorImage()->orderBy('id')->get();
        $usedImageIds = [];

        $newImages = $data['image'] ?? [];

        foreach ($newImages as $item) {

            $imageId = $item['id'] ?? null;
            $file = $item['file'] ?? null;

            if ($imageId) {

                $existing = $oldImages->firstWhere('id', $imageId);
                if (! $existing) continue;

                if ($file instanceof UploadedFile) {
                    UploadHelper::deleteFile($existing->image);
                    $path = UploadHelper::uploadImage($file, 'sponsors');
                    $existing->update(['image' => $path]);
                }

                $usedImageIds[] = $existing->id;
            }

            if (!$imageId && $file instanceof UploadedFile) {

                $path = UploadHelper::uploadImage($file, 'sponsors');

                $new = $this->sponsorImageRepository->create([
                    'sponsor_id' => $sponsor->id,
                    'image'      => $path,
                ]);

                $usedImageIds[] = $new->id;
            }
        }

        $oldImages
            ->whereNotIn('id', $usedImageIds)
            ->each(function ($img) {
                UploadHelper::deleteFile($img->image);
                $img->delete();
            });

        return $sponsor->load('sponsorImage', 'section');
    });
}


    public function handleDelete(string $section_id, string $id): bool
    {
        return DB::transaction(function () use ($section_id, $id) {

            $sponsor = $this->sponsorRepository->getBySectionAndId($section_id, $id);

            foreach ($sponsor->sponsorImage as $image) {
                UploadHelper::deleteFile($image->image);
            }
            return $this->sponsorRepository->delete($id);
        });
    }
}
  
<?php
namespace App\Http\Handlers;

use App\Contracts\Interfaces\TeamInterface;
use App\Contracts\Repositories\TeamPhotoRepository;
use App\Helpers\UploadHelper;
use App\Models\Team;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class TeamHandler
{
    protected TeamInterface $teamRepository;
    protected TeamPhotoRepository $teamPhotoRepository;

    public function __construct(TeamInterface $teamRepository, TeamPhotoRepository $teamPhotoRepository)
    {
        $this->teamRepository      = $teamRepository;
        $this->teamPhotoRepository = $teamPhotoRepository;
    }

    public function handleCreate(array $data, string $section_id): ?Team
    {
        return DB::transaction(function () use ($data, $section_id) {

            $team = $this->teamRepository->create([
                'section_id'  => $section_id,
                'title'       => $data['title'] ?? null,
                'description' => $data['description'] ?? null,
            ]);

            if (! empty($data['items']) && is_array($data['items'])) {
                foreach ($data['items'] as $item) {
                    $path = null;
                    if (isset($item['photo']) && $item['photo'] instanceof UploadedFile) {
                        $path = UploadHelper::uploadImage($item['photo'], 'teams');
                    }

                    $this->teamPhotoRepository->create([
                        'team_id'  => $team->id,
                        'photo'    => $path,
                        'position' => $item['position'] ?? null,
                    ]);
                }
            }
            return $team->load('teamPhotos', 'section');
        });
    }

  public function handleUpdate(array $data, string $section_id, string $id): ?Team
{
    return DB::transaction(function () use ($data, $section_id, $id) {

        $team = $this->teamRepository->getBySectionAndId($section_id, $id);

        if (! $team) {
            throw new \Exception("Team tidak ditemukan");
        }

        $team->update([
            'title'       => $data['title'] ?? $team->title,
            'description' => $data['description'] ?? $team->description,
        ]);

        $oldPhotoIds = $team->teamPhotos->pluck('id')->toArray();
        $usedIds = [];


        foreach ($data['items'] ?? [] as $item) {

            $photoId = $item['id'] ?? null;
            $uploadedFile = $item['photo'] ?? null;

            if ($photoId) {

                $existing = $team->teamPhotos()->find($photoId);

                if (! $existing) {
                    continue; 
                }

                if ($uploadedFile instanceof UploadedFile) {
                    UploadHelper::deleteFile($existing->photo);
                    $path = UploadHelper::uploadImage($uploadedFile, 'teams');
                } else {
                    $path = $existing->photo;
                }

                $existing->update([
                    'photo'    => $path,
                    'position' => $item['position'] ?? $existing->position,
                ]);

                $usedIds[] = $photoId; 
            }

            if (!$photoId && $uploadedFile instanceof UploadedFile) {

                $path = UploadHelper::uploadImage($uploadedFile, 'teams');

                $newPhoto = $team->teamPhotos()->create([
                    'photo'    => $path,
                    'position' => $item['position'] ?? null,
                ]);

                $usedIds[] = $newPhoto->id; 
            }
        }

        $toDelete = array_diff($oldPhotoIds, $usedIds);

        foreach ($toDelete as $deleteId) {
            $photo = $team->teamPhotos()->find($deleteId);
            if ($photo) {
                UploadHelper::deleteFile($photo->photo);
                $photo->delete();
            }
        }

        return $team->load('teamPhotos', 'section');
    });
}

    public function handleDelete(string $section_id, string $id): bool
    {
        return DB::transaction(function () use ($section_id, $id) {

            $team = $this->teamRepository->getBySectionAndId($section_id, $id);

            foreach ($team->teamPhotos as $photo) {
                UploadHelper::deleteFile($photo->photo);
            }
            return $this->teamRepository->delete($id);
        });
    }
}

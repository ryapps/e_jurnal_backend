<?php

namespace App\Http\Handlers;

use App\Contracts\Interfaces\HighlightInterface;
use App\Helpers\UploadHelper;
use App\Models\Highlight;
use Illuminate\Http\UploadedFile;

class HighlightHandler
{
    protected HighlightInterface $highlightRepository;

    public function __construct(HighlightInterface $highlightRepository)
    {
        $this->highlightRepository = $highlightRepository;
    }

    public function handleCreate(array $data): Highlight
    {
        if (isset($data['icon']) && $data['icon'] instanceof UploadedFile) {
            $data['icon'] = UploadHelper::uploadImage($data['icon'], 'highlights');
        }

        return $this->highlightRepository->create($data);
    }

    public function handleUpdate(array $data, string $id): ?Highlight
    {
        $highlight = $this->highlightRepository->getById($id);
        if (!$highlight) {
            return null;
        }

        if (isset($data['icon']) && $data['icon'] instanceof UploadedFile) {
            UploadHelper::deleteFile($highlight->icon);
            $data['icon'] = UploadHelper::uploadImage($data['icon'], 'highlights');
        }

        return $this->highlightRepository->update($id, $data);
    }

    public function handleDelete(string $id): bool
    {
        $highlight = $this->highlightRepository->getById($id);
        if (!$highlight) {
            return false;
        }

        UploadHelper::deleteFile($highlight->icon);

        return $this->highlightRepository->delete($id);
    }
}

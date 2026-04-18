<?php

namespace App\Http\Handlers;

use App\Contracts\Interfaces\NewsInterface;
use App\Helpers\UploadHelper;
use App\Models\News;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class NewsHandler
{
    protected NewsInterface $newsRepository;

    public function __construct(NewsInterface $newsRepository)
    {
        $this->newsRepository = $newsRepository;
    }

    public function handleCreate(array $data): News
    {

        if (isset($data['thumbnail']) && $data['thumbnail'] instanceof UploadedFile) {
            $data['thumbnail'] = UploadHelper::uploadImage($data['thumbnail'], 'news');
        }

        $data['slug'] = Str::slug($data['title']);

        $data['is_published'] = $data['is_published'] ?? true;

        return $this->newsRepository->create($data);
    }

    public function handleUpdate(array $data, string $id): ?News
    {
        $news = $this->newsRepository->getById($id);
        if (!$news) {
            throw new \Exception("Berita dengan ID $id tidak ditemukan.");
        }

        if (isset($data['thumbnail']) && $data['thumbnail'] instanceof UploadedFile) {
            if ($news->thumbnail) {
                UploadHelper::deleteFile($news->thumbnail);
            }

            $data['thumbnail'] = UploadHelper::uploadImage($data['thumbnail'], 'news');
        } else {
            unset($data['thumbnail']);
        }

        if (isset($data['title']) && $news->title !== $data['title']) {
            $data['slug'] = Str::slug($data['title']);
        }

        return $this->newsRepository->update($id, $data);
    }

    public function handleDelete(string $id): bool
    {
        $news = $this->newsRepository->getById($id);
        if (!$news) {
            return false;
        }

        if ($news->thumbnail) {
            UploadHelper::deleteFile($news->thumbnail);
        }

        return $this->newsRepository->delete($id);
    }
}

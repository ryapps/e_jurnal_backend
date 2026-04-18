<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\NewsInterface;
use App\Models\News;
use Illuminate\Pagination\LengthAwarePaginator;

class NewsRepository implements NewsInterface
{
    protected $model;

    public function __construct(News $news)
    {
        $this->model = $news;
    }

    public function getAll()
    {
        return $this->model
            ->with('category')
            ->latest()
            ->get();
    }

    // Paginate news with optional search and category filter
    public function paginate(int $perPage = 10, ?string $search = null, ?string $categoryId = null): LengthAwarePaginator {

        $query = $this->model->with('category');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%")
                    ->orWhere('hashtags', 'like', "%{$search}%");
            });
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        return $query->latest()->paginate($perPage);
    }

    // Get news by ID
    public function getById(string $id): ?News
    {
        return $this->model
            ->with('category')
            ->find($id);
    }

    // Get news by slug
    public function getBySlug(string $slug): ?News
    {
        return $this->model
            ->where('slug', $slug)
            ->with('category')
            ->first();
    }

    // Increment views by news ID
    public function incrementViews(string $id): void
    {
        $this->model->where('id', $id)->increment('views');
    }

    // Increment views by news slug
    public function incrementViewsBySlug(string $slug): void
    {
        $this->model->where('slug', $slug)->increment('views');
    }

    // Create a new news entry
    public function create(array $data): News
    {
        return $this->model->create($data);
    }

    // Update an existing news entry
    public function update(string $id, array $data): ?News
    {
        $news = $this->model->find($id);

        if (!$news) {
            return null;
        }

        $news->fill($data);
        $news->save();

        return $news->refresh();
    }

    // Delete a news entry
    public function delete(string $id): bool
    {
        $news = $this->model->find($id);
        if (!$news) return false;

        return (bool) $news->delete();
    }

    // Search news with optional search term
    public function search(?string $search, int $perPage = 10): LengthAwarePaginator
    {
        $query = $this->model
            ->with('category')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%")
                        ->orWhere('hashtags', 'like', "%{$search}%");
                });
            });

        return $query->latest()->paginate($perPage);
    }
}

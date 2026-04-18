<?php
namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\FaqInterface;
use App\Models\Faq;

class FaqRepository implements FaqInterface
{
    protected $model;

    public function __construct(Faq $faq)
    {
        $this->model = $faq;
    }

    public function getAll()
    {
        return $this->model->with('section')->get();
    }

    public function paginate(int $perPage = 10)
    {
        $sectionId = request()->route('section_id');

        return $this->model
            ->when($sectionId, fn($q) => $q->where('section_id', $sectionId))
            ->with('section')
            ->paginate($perPage);
    }

    public function getById(string $id): ?Faq
    {
        return $this->model->with('section')->find($id);
    }

    public function create(array $data): Faq
    {
        return Faq::create($data);
    }

    public function update(string $section_id, string $id, array $data): ?Faq
    {
        $faq = $this->model
            ->where('section_id', $section_id)
            ->where('id', $id)
            ->first();

        if (! $faq) {
            return null;
        }

        $faq->fill($data);
        $faq->save();

        return $faq->refresh();
    }

    public function delete(string $id): bool
    {
        $faq = $this->model->find($id);
        if (! $faq) {
            return false;
        }

        return $faq->delete();
    }

    public function getBySlug(string $slug): ?Faq
    {
        return $this->model->with('section')->where('slug', $slug)->firstOrFail();
    }

    public function getBySectionAndId(string $section_id, string $id)
    {
        return $this->model
            ->where('section_id', $section_id)
            ->where('id', $id)
            ->first();
    }
}

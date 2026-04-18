<?php
namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\TestimonialInterface;
use App\Models\Testimonial;
use PHPUnit\Metadata\Test;

class TestimonialRepository implements TestimonialInterface
{

    protected $model;
    public function __construct(Testimonial $testimonial)
    {
        $this->model = $testimonial;
    }
    public function getAll()
    {
        return $this->model->with('section')->latest()->get();
    }

    public function paginate(int $perPage = 10)
    {
        $sectionId = request()->route('section_id');

        return $this->model
            ->when($sectionId, fn($q) => $q->where('section_id', $sectionId))
            ->with('section')
            ->paginate($perPage);
    }

    public function getById(string $id): ?Testimonial
    {
        return $this->model->with('section')->find($id);
    }

    public function getBySlug(string $slug): ?Testimonial
    {
        return $this->model->with('section')->bySlug($slug)->first();
    }

    public function create(array $data): Testimonial
    {
        return $this->model->create($data);
    }

    public function update(string $section_id, string $id, array $data): ?Testimonial
    {
        $testimonial = $this->model
            ->where('section_id', $section_id)
            ->where('id', $id)
            ->first();

        if (! $testimonial) {
            return null;
        }

        $testimonial->fill($data);
        $testimonial->save();

        return $testimonial->refresh();
    }

    public function delete(string $id): bool
    {
        $testimonial = Testimonial::find($id);
        if (! $testimonial) {
            return false;
        }

        return (bool) $testimonial->delete();
    }

    public function getBySectionAndId(string $section_id, string $id): ?Testimonial
    {
        return $this->model
            ->where('section_id', $section_id)
            ->where('id', $id)
            ->first();
    }
}

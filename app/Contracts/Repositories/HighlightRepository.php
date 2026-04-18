<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\HighlightInterface;
use App\Models\Highlight;

class HighlightRepository implements HighlightInterface
{
    public function getAll()
    {
        return Highlight::with('section')->latest()->get();
    }

    public function paginate(int $perPage = 10)
    {
        return Highlight::with('section')->latest()->paginate($perPage);
    }

    public function getById(string $id): ?Highlight
    {
        return Highlight::with('section')->find($id);
    }

    public function create(array $data): Highlight
    {
        return Highlight::create($data);
    }

    public function update(string $id, array $data): ?Highlight
    {
        $highlight = Highlight::find($id);
        if (!$highlight) return null;

        $highlight->update($data);
        return $highlight;
    }

    public function delete(string $id): bool
    {
        $highlight = Highlight::find($id);
        if (!$highlight) return false;

        return $highlight->delete();
    }

    public function getBySlug(string $slug): ?Highlight
    {
        return Highlight::with('section')->bySlug($slug)->first();
    }

    public function getBySection(string $sectionId)
    {
        return Highlight::with('section')->bySection($sectionId)->get();
    }

    public function getHeader(string $sectionId): ?Highlight
    {
        return Highlight::with('section')->main()->bySection($sectionId)->first();
    }

    public function getPoints(string $sectionId)
    {
        return Highlight::with('section')->points()->bySection($sectionId)->active()->get();
    }

    public function toggleActive(string $id): ?Highlight
    {
        $highlight = Highlight::find($id);
        if (!$highlight) return null;

        $highlight->update([
            'is_active' => !$highlight->is_active,
        ]);

        return $highlight;
    }
}

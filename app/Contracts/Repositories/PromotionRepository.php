<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\PromotionInterface;
use App\Models\Promotion;

class PromotionRepository implements PromotionInterface
{
    public function getAll()
    {
        return Promotion::with('section')->get();
    }

    public function paginate(int $perPage = 10)
    {
        return Promotion::with('section')->paginate($perPage);
    }

    public function getById(string $id): ?Promotion
    {
        return Promotion::with('section')->find($id);
    }

    public function create(array $data): Promotion
    {
        return Promotion::create($data);
    }

    public function update(string $id, array $data): ?Promotion
    {
        $promotion = Promotion::find($id);
        if (!$promotion) return null;

        $promotion->update($data);
        return $promotion;
    }

    public function delete(string $id): bool
    {
        $promotion = Promotion::find($id);
        if (!$promotion) return false;

        return $promotion->delete();
    }

    public function getBySlug(string $slug): ?Promotion
    {
        return Promotion::with('section')->where('slug', $slug)->firstOrFail();
    }

    public function getBySection(string $sectionId)
    {
        return Promotion::with('section')->where('section_id', $sectionId)->get();
    }
}

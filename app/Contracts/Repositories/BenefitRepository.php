<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\BenefitInterface;
use App\Models\Benefit;

class BenefitRepository implements BenefitInterface
{
    public function getAll()
    {
        return Benefit::with('section')->get();
    }

    public function paginate(int $perPage = 10)
    {
        return Benefit::with('section')->paginate($perPage);
    }

    public function getById(string $id): ?Benefit
    {
        return Benefit::with('section')->find($id);
    }

    public function create(array $data): Benefit
    {
        return Benefit::create($data);
    }

    public function update(string $id, array $data): ?Benefit
    {
        $benefit = Benefit::find($id);
        if (!$benefit) return null;

        $benefit->update($data);
        return $benefit;
    }

    public function delete(string $id): bool
    {
        $benefit = Benefit::find($id);
        if (!$benefit) return false;

        return $benefit->delete();
    }

    public function getBySlug(string $slug): ?Benefit
    {
        return Benefit::with('section')->where('slug', $slug)->firstOrFail();
    }

    public function getBySection(string $sectionId)
    {
        return Benefit::with('section')->where('section_id', $sectionId)->get();
    }
}

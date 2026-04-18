<?php
namespace App\Contracts\Interfaces;

use App\Models\Testimonial;

interface TestimonialInterface
{
    public function getAll();
    public function paginate(int $perPage = 10);
    public function getById(string $id): ?Testimonial;
    public function getBySlug(string $slug): ?Testimonial;
    public function create(array $data): Testimonial;
    public function update(string $section_id, string $id, array $data): ?Testimonial;
    public function delete(string $id): bool;
    public function getBySectionAndId(string $section_id, string $id): ?Testimonial;
}

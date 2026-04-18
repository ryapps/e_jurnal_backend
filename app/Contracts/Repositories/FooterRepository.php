<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\FooterInterface;
use App\Models\Footer;

class FooterRepository implements FooterInterface
{
    protected $model;

    public function __construct(Footer $footer)
    {
        $this->model = $footer;
    }

    public function getAll()
    {
        return $this->model->with('section')->get();
    }

    public function paginate(int $perPage = 10)
    {
        return $this->model->with('section')->paginate($perPage);
    }

    public function getById(string $id): ?Footer
    {
        return $this->model->with('section')->find($id);
    }

    public function create(array $data): Footer
    {
        return $this->model->create($data);
    }

    public function update(string $section_id, string $id, array $data): ?Footer
    {
        $footer = $this->model->where('section_id', $section_id)->where('id', $id)->first();

        if (!$footer) {
            return null;
        }

        $footer->fill($data);
        $footer->save();

        return $footer->refresh();
    }

    public function delete(string $id): bool
    {
        $footer = $this->model->find($id);
        if (!$footer) return false;

        return (bool) $footer->delete();
    }

    public function getBySlug(string $section_id, string $slug): ?Footer
    {
        return $this->model->where('section_id', $section_id)->where('slug', $slug)->first();
    }

    public function getBySectionAndId(string $section_id, string $id): ?Footer
    {
        return $this->model->where('section_id', $section_id)->where('id', $id)->first();

    }
}

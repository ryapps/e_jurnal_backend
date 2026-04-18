<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\LandingPageAppsInterface;
use App\Models\LandingPageApp;
use Illuminate\Support\Facades\DB;

class LandingPageAppsRepository implements LandingPageAppsInterface
{
    protected $model;

    public function __construct(LandingPageApp $landingPageApp)
    {
        $this->model = $landingPageApp;
    }

    // Mengambil semua data
    public function getAll()
    {
        return $this->model->with('application','application.section')->get();
    }

    // Pagination
    public function paginate(int $perPage = 10)
    {
        return $this->model->with('application','application.section')->paginate($perPage);
    }

    // Get by ID
    public function getById(string $id): ?LandingPageApp
    {
        return $this->model->with('application','application.section')->find($id);
    }

    // Membuat banyak data sekaligus (transaction)
    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            $applicationIds = $data['application_id'] ?? null;
            $leadInText = $data['lead_in_text'] ?? null;

            // jika single id diubah jadi array 1 item
            if (!is_array($applicationIds)) {
                $applicationIds = [$applicationIds];
            }

            $createdItems = collect();

            foreach ($applicationIds as $appId) {
                $createdItems->push(
                    $this->model->create([
                        'lead_in_text'   => $leadInText,
                        'application_id' => $appId,
                    ])->load('application')
                );
            }

            return $createdItems;
        });
    }

    // Update data (transaction)
    public function update(array $data, string $id): ?LandingPageApp
    {
        return DB::transaction(function () use ($data, $id) {
            $item = $this->model->find($id);
            if (!$item) return null;

            $item->lead_in_text = $data['lead_in_text'] ?? $item->lead_in_text;

            if (isset($data['application_id']) && count($data['application_id']) > 0) {
                $item->application_id = $data['application_id'][0]; // ambil index pertama
            }

            $item->save();

            return $item->refresh()->load('application');
        });
    }

    // Delete data (transaction)
    public function delete(string $id): bool
    {
        return DB::transaction(function () use ($id) {
            $item = $this->model->find($id);
            if (!$item) return false;

            return $item->delete();
        });
    }
}

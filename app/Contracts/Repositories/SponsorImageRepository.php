<?php
namespace App\Contracts\Repositories;
use App\Contracts\Interfaces\SponsorImageInterface;
use App\Models\SponsorImage;

class SponsorImageRepository implements SponsorImageInterface
{
    protected $model;

    public function __construct(SponsorImage $model)
    {
        $this->model = $model;
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }
}

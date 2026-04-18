<?php
namespace App\Http\Handlers;

use App\Contracts\Repositories\BackgroundRepository;
use App\Helpers\UploadHelper;
use Illuminate\Http\UploadedFile;

class BackgroundHandler
{
    protected BackgroundRepository $repo;

    public function __construct(BackgroundRepository $repo)
    {
        $this->repo = $repo;
    }

    public function handleCreate(array $data)
    {
        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $data['image'] = UploadHelper::uploadImage($data['image'], 'background');
        }

        return $this->repo->store($data);
    }

    public function handleUpdate(array $data, string $id)
    {
        $background = $this->repo->show($id);

        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            
            $newImage = UploadHelper::uploadImage($data['image'], 'background');
            UploadHelper::deleteFile($background->image);

            $data['image'] = $newImage;
        }

        $this->repo->update($id, $data);
        return $this->repo->show($id);
    }

    public function handleDelete(string $id)
    {
        $background = $this->repo->show($id);
        UploadHelper::deleteFile($background->image);

        return $this->repo->delete($id);
    }
}

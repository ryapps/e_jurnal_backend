<?php
namespace App\Http\Handlers;

use App\Contracts\Interfaces\TestimonialInterface;
use App\Helpers\UploadHelper;
use App\Models\Testimonial;
use Illuminate\Http\UploadedFile;

class TestimonialHandler
{
    protected TestimonialInterface $testimonialRepository;

    public function __construct(TestimonialInterface $testimonialRepository)
    {
        $this->testimonialRepository = $testimonialRepository;
    }

    public function handleCreate(array $data, string $section_id): Testimonial
    {
        if (isset($data['photo']) && $data['photo'] instanceof UploadedFile) {
            $data['photo'] = UploadHelper::uploadImage($data['photo'], 'testimonials');
        }

        $data['section_id'] = $section_id;
        return $this->testimonialRepository->create($data);
    }


    public function handleUpdate(array $data, string $section_id, string $id): ?Testimonial
    {
        $testimonial = $this->testimonialRepository->getById($id);
        if (! $testimonial) {
            return null;
        }

        if (isset($data['photo']) && $data['photo'] instanceof UploadedFile) {
            UploadHelper::deleteFile($testimonial->photo);
            $data['photo'] = UploadHelper::uploadImage($data['photo'], 'testimonials');
        }

        return $this->testimonialRepository->update($section_id,$id, $data);
    }

    public function handleDelete(string $section_id, string $id): bool
    {
        $testimonial = $this->testimonialRepository->getBySectionAndId($section_id,$id);
        if (! $testimonial) {
            return false;
        }

        UploadHelper::deleteFile($testimonial->photo);
        return $this->testimonialRepository->delete($id);
    }
}

<?php
namespace App\Http\Handlers;

use App\Contracts\Repositories\LessonRepository;
use App\Helpers\GenerateCodeHelper;

class LessonHandler
{
    protected $repo;
    public function __construct(LessonRepository $repo)
    {
        $this->repo = $repo;
    }

    public function HandleCreate(array $data)
    {
        $data['code'] = GenerateCodeHelper::generateCode(6);
        return $this->repo->store($data);
    }

        public function handleResetCode(string $lessonId)
    {
        $lesson = $this->repo->show($lessonId);

        if (!$lesson) {
            throw new \Exception("Lesson Tidak Di Temukan");
        }

        $newCode = GenerateCodeHelper::generateCode(6);

        $this->repo->update($lessonId, [
            'code' => $newCode,
        ]);

        return $newCode;
    }
}

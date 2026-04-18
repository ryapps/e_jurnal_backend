<?php
namespace App\Http\Handlers;

use App\Contracts\Interfaces\LessonInterface;
use App\Contracts\Interfaces\LessonStudentInterface;
use Symfony\Component\HttpKernel\Exception\HttpException;

class StudentHandler
{
    protected LessonInterface $lesson;
    protected LessonStudentInterface $lessonStudent;

    public function __construct(LessonInterface $lesson, LessonStudentInterface $lessonStudent)
    {
        $this->lesson = $lesson;
        $this->lessonStudent = $lessonStudent;
    }

    public function join(array $data)
    {
        $lesson = $this->lesson->getLessonByCode($data['code']);

        if (! $lesson) {
            throw new HttpException(404, 'Kode Mapel tidak ditemukan');
        }

        // siswa join kelas
        $alreadyJoined = $lesson->students()
            ->where('profile_id', auth()->user()->profile->id)
            ->exists();

        if ($alreadyJoined) {
            throw new HttpException(400, 'Anda sudah bergabung ke Mapel ini');
        }
        // cek kelas sudah penuh
        if ($lesson->limit !== null && $lesson->students_count >= $lesson->limit) {
            throw new HttpException(400, 'Mapel sudah penuh');
        }

        $this->lessonStudent->store([
            'profile_id' => auth()->user()->profile->id,
            'lesson_id'  => $lesson->id,
        ]);

        return $lesson;
    }
}

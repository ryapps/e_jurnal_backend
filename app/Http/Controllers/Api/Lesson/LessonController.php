<?php

namespace App\Http\Controllers\Api\Lesson;

use App\Contracts\Interfaces\AssignmentInterface;
use App\Contracts\Interfaces\LessonInterface;
use App\Helpers\BaseDatatable;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Handlers\LessonHandler;
use App\Http\Requests\Lesson\StoreRequest;
use App\Http\Requests\Lesson\UpdateRequest;
use App\Http\Resources\DefaultResource;
use App\Http\Resources\LessonResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Throwable;

class LessonController extends Controller
{

    private $lesson;
    private $assignment;
    private $handler;

    public function __construct(
        LessonInterface $lesson,
        AssignmentInterface $assignment,
        LessonHandler $handler
    ) 
    {
        $this->lesson = $lesson;
        $this->assignment = $assignment;
        $this->handler    = $handler;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(string $classroom_id): JsonResponse
    {
        try {
            $lesson = $this->lesson->get($classroom_id);
            return ResponseHelper::success(LessonResource::collection($lesson), 'Mapel berhasil di ambil', 200
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal  Mengambil Mapel: ' . $th->getMessage(), 400);
        }
    }

    /**
     * Get lesson by user (teacher)
     */
    public function getLessonByUser(): JsonResponse
    {
        try {
            $lessons = $this->lesson->getLessonByUser(auth()->user()->profile->id);

            return ResponseHelper::success(
                LessonResource::collection($lessons),
                'Lesson berhasil diambil'
            );
        } catch (Throwable $th) {
            return ResponseHelper::error(
                'Gagal mengambil lesson: ' . $th->getMessage(),
                400
            );
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request): JsonResponse
    {
        $data = $request->validated();
        try {
            $lesson = $this->handler->handleCreate($data);
            return ResponseHelper::success(new LessonResource($lesson), 'Mapel berhasil dibuat', 201
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal Membuat Mapel: ' . $th->getMessage(), 400);
        }
    }

    //Reset Code
    public function resetCode($id)
    {
        try {
            $lesson = $this->handler->handleResetCode($id);
            return ResponseHelper::success($lesson, 'Kode berhasil di reset', 201
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal Mereset Kode: ' . $th->getMessage(), 400);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        try {
            $lesson = $this->lesson->show($id);
            return ResponseHelper::success(new LessonResource($lesson), 'Mapel berhasil di ambil', 200
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal  Mengambil Mapel: ' . $th->getMessage(), 400);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, string $id): JsonResponse
    {
        try {
            $lesson = $this->lesson->update($id, $request->validated());

            if (!$lesson) {
                return ResponseHelper::error(
                    'Lesson tidak ditemukan',
                    404
                );
            }

            return ResponseHelper::success(
                new LessonResource($lesson),
                'Lesson berhasil diperbarui'
            );
        } catch (Throwable $th) {
            return ResponseHelper::error(
                'Gagal memperbarui lesson: ' . $th->getMessage(),
                400
            );
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $deleted = $this->lesson->delete($id);

            if (!$deleted) {
                return ResponseHelper::error(
                    'Lesson tidak ditemukan',
                    404
                );
            }

            return ResponseHelper::success(
                null,
                'Lesson berhasil dihapus'
            );
        } catch (Throwable $th) {
            return ResponseHelper::error(
                'Gagal menghapus lesson: ' . $th->getMessage(),
                400
            );
        }
    }

    /**
     * Datatable lesson in classroom
     */
    public function tableLessonInClassroom(Request $request)
    {
        try {
            $lesson = $this->lesson->get($request->classroom_id ?? '-');
            $selectedIds = $lesson->pluck('id')->toArray();

            $data = $this->assignment->customQuery($selectedIds);

            return BaseDatatable::Table($data);
        } catch (Throwable $th) {
            return ResponseHelper::error(
                'Gagal memuat tabel lesson: ' . $th->getMessage(),
                400
            );
        }
    }
}

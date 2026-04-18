<?php

namespace App\Http\Controllers;

use App\Http\Requests\TeamRequest;
use App\Contracts\Interfaces\TeamInterface;
use App\Helpers\ResponseHelper;
use App\Http\Resources\Team\TeamResource;
use App\Http\Resources\Team\TeamPaginateResource;
use App\Helpers\PaginateHelper;
use App\Http\Handlers\TeamHandler;
use Illuminate\Http\JsonResponse;

class TeamController extends Controller
{
    protected TeamInterface $teamRepository;
    protected TeamHandler $teamHandler;

    public function __construct(TeamInterface $teamRepository, TeamHandler $teamHandler)
    {
        $this->teamRepository = $teamRepository;
        $this->teamHandler = $teamHandler;
    }

    public function index(): JsonResponse
    {
        try {
            $perPage = request()->get('per_page', 10);
            $teams = $this->teamRepository->paginate($perPage);

            return ResponseHelper::success(
                new TeamPaginateResource($teams, PaginateHelper::getPaginate($teams)),
                'Daftar team berhasil diambil',
                pagination: true
            );

        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil data team: ' . $th->getMessage(), 400);
        }
    }

    public function show(string $section_id, string $id): JsonResponse
    {
        try {
            $team = $this->teamRepository->getBySectionAndId($section_id, $id);

            if (!$team) {
                return ResponseHelper::error('Team tidak ditemukan di section ini', 404);
            }

            return ResponseHelper::success(new TeamResource($team), 'Detail team berhasil diambil');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil detail team: ' . $th->getMessage(), 400);
        }
    }

    public function store(TeamRequest $request, string $section_id): JsonResponse
    {
        try {
            $team = $this->teamHandler->handleCreate($request->validated(), $section_id);

            return ResponseHelper::success(new TeamResource($team), 'Team berhasil dibuat', 201);
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal membuat team: ' . $th->getMessage(), 400);
        }
    }

    public function update(TeamRequest $request, string $section_id, string $id): JsonResponse
    {
        try {
            $data = $request->all();

            $team = $this->teamHandler->handleUpdate($data, $section_id, $id);

            if (!$team) {
                return ResponseHelper::error('Team tidak ditemukan di section ini', 404);
            }

            return ResponseHelper::success(new TeamResource($team), 'Team berhasil diperbarui');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal memperbarui team: ' . $th->getMessage(), 400);
        }
    }

    public function destroy(string $section_id, string $id): JsonResponse
    {
        try {
            $deleted = $this->teamHandler->handleDelete($section_id, $id);
            if (!$deleted) {
                return ResponseHelper::error('Team tidak ditemukan di section ini', 404);
            }

            return ResponseHelper::success(null, 'Team berhasil dihapus');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal menghapus team: ' . $th->getMessage(), 400);
        }
    }
}

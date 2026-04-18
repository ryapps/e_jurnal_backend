<?php
namespace App\Http\Controllers\Api\Background;

use App\Contracts\Interfaces\BackgroundInterface;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Handlers\BackgroundHandler;
use App\Http\Requests\Background\StoreRequest;
use App\Http\Resources\BackgroundResource;

class BackgroundController extends Controller
{
    private BackgroundInterface $background;
    private BackgroundHandler $handler;

    public function __construct(BackgroundInterface $background, BackgroundHandler $handler)
    {
        $this->background = $background;
        $this->handler    = $handler;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $backgrounds = $this->background->get();

            return ResponseHelper::success(BackgroundResource::collection($backgrounds), 'Background berhasil diambil');
        } catch (\Exception $th) {
            return ResponseHelper::error('Gagal mendapatkan background: ' . $th->getMessage(), 400);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        $data = $request->validated();

        try {
            $background = $this->handler->handleCreate($data);

            return ResponseHelper::success(new BackgroundResource($background), 'Background berhasil dibuat', 201);
        } catch (\Exception $th) {
            return ResponseHelper::error('Gagal membuat background: ' . $th->getMessage(), 400);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreRequest $request, string $id)
    {
        $data = $request->validated();
        try {
            $background = $this->handler->handleUpdate($data, $id);
            return ResponseHelper::success(new BackgroundResource($background), 'Background berhasil diupdate');
        } catch (\Exception $th) {
            return ResponseHelper::error('Gagal mengupdate background: ' . $th->getMessage(), 400);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $this->handler->handleDelete($id);
            return ResponseHelper::success('Background berhasil dihapus', 200);
        } catch (\Exception $th) {
            return ResponseHelper::error('Gagal menghapus background: ' . $th->getMessage(), 400);
        }
    }
}

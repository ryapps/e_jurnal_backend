<?php

namespace App\Http\Controllers\Api\Note;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Contracts\Interfaces\NoteInterface;
use App\Http\Requests\Note\StoreRequest;
use App\Http\Requests\Note\UpdateRequest;
use App\Http\Resources\DefaultResource;
use App\Http\Resources\NoteResource;

class NoteController extends Controller
{
    private $note;

    public function __construct(NoteInterface $note)
    {
        $this->note = $note;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $note = $this->note->getNoteByUser(auth()->user()->profile->id);
        return NoteResource::make($note)->response()->setStatusCode(200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        $data = $request->validated();

        $data['profile_id'] = auth()->user()->profile->id;

        $note = $this->note->store($data);

        return DefaultResource::make(['code' => 200, 'message' => 'Berhasil menambahkan catatan'])->response()->setStatusCode(200);
        // return NoteResource::make($note)->response()->setStatusCode(200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $note = $this->note->show($id);

        return NoteResource::make($note)->response()->setStatusCode(200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, string $id)
    {
        $data = $request->validated();

        $this->note->update($id, $data);
        return DefaultResource::make(['code' => 200, 'message' => 'Berhasil mengubah catatan'])->response()->setStatusCode(200);
        
        // $note = $this->note->show($id);
        // return NoteResource::make($note)->response()->setStatusCode(200);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $note = $this->note->show($id);
        $delete = $this->note->delete($id);

        if ($delete) {
            return DefaultResource::make(['code' => 200, 'message' => 'Berhasil menghapus catatan'])->response()->setStatusCode(200);

            // return NoteResource::make($note)->response()->setStatusCode(200);
        }

        return DefaultResource::make(['code' => 500, 'message' => 'Gagal menghapus catatan'])->response()->setStatusCode(500);
    }
}

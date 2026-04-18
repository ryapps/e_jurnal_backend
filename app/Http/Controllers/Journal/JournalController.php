<?php

namespace App\Http\Controllers\Journal;

use App\Contracts\Interfaces\JournalInterface;
use App\Contracts\Interfaces\User\ProfileInterface;
use App\Helpers\BaseDatatable;
use App\Http\Controllers\Controller;
use App\Http\Requests\ExportJournalRequest;
use App\Http\Requests\Journal\StoreRequest;
use App\Http\Requests\Journal\UpdateRequest;
use App\Http\Resources\DefaultResource;
use App\Http\Resources\JournalResource;
use App\Services\JournalExportService;
use Illuminate\Http\Request;
use App\Helpers\ResponseHelper;
use App\Http\Resources\Classroom\JournalDetailResource;

class JournalController extends Controller
{
    private JournalInterface $journal;
    private ProfileInterface $profile;
    private JournalExportService $exportService;

    public function __construct(JournalInterface $journal, ProfileInterface $profile, JournalExportService $exportService)
    {
        $this->journal = $journal;
        $this->profile = $profile;
        $this->exportService = $exportService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $journals = $this->journal->getJournalByUser(auth()->user()->profile->id);

        return JournalResource::make($journals)->response()->setStatusCode(200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        $data = $request->validated();

        $this->journal->store($data);

        return DefaultResource::make(['code' => 201, 'message' => 'Berhasil menambahkan jurnal'])->response()->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $journal = $this->journal->show($id);

        return JournalResource::make($journal)->response()->setStatusCode(200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, string $id)
    {
        $data = $request->validated();

        $this->journal->update($id, $data);

        return DefaultResource::make(['code' => 200, 'message' => 'Berhasil memperbarui jurnal'])->response()->setStatusCode(200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $delete = $this->journal->delete($id);

        if ($delete) {
            return DefaultResource::make(['code' => 200, 'message' => 'Berhasil menghapus jurnal'])->response()->setStatusCode(200);
        }

        return DefaultResource::make(['code' => 500, 'message' => 'Gagal menghapus jurnal'])->response()->setStatusCode(500);
    }

    //mengexpor jurnal
    public function export(ExportJournalRequest $request)
    {
        try {
            $data = $request->validated();

            return $this->exportService->download($data);

        } catch (\Throwable $e) {

            return ResponseHelper::error($e->getMessage(),
                'Gagal mengekspor jurnal',
            );
        }
    }

    /**
     * Delete export journal
     */
    public function deleteExport(Request $request)
    {
        $path = $request->path;
        $delete = $this->journal->deleteExportJournal($path);

        if ($delete) {
            return DefaultResource::make(['code' => 200, 'message' => 'Berhasil menghapus file'])->response()->setStatusCode(200);
        }

        return DefaultResource::make(['code' => 500, 'message' => 'Gagal menghapus file'])->response()->setStatusCode(500);
    }

    public function tableJournal(Request $request)
    {
        $data = $this->journal->getWhere(["classroom_id" => $request->classroom_id])->get();

        return BaseDatatable::TableV2($data->toArray());
    }

    public function tableJournalV2(Request $request)
    {
        $query = ['related_code' => $request->code];

        $userSchool = $this->profile->getWhereData($query);
        $selectedIds = $userSchool->pluck('id')->toArray();

        $payload = [];
        if($request->date) $payload["date"] = $request->date;

        $classrooms = $this->journal->getJournalSchool($selectedIds,$payload);

        return BaseDatatable::Table($classrooms);
    }

    //get detail journal
    public function getJournalDetail(Request $request, $journalId)
    {
        try {
            $search = $request->query('search');
            $status = $request->query('status');

            $journal = $this->journal->getJournalDetail($journalId, $search, $status);

            return ResponseHelper::success(
                new JournalDetailResource($journal),
                'Detail jurnal berhasil diambil'
            );

        } catch (\Throwable $th) {
            return ResponseHelper::error(
                'Gagal mengambil detail jurnal: ' . $th->getMessage(),
                400
            );
        }
    }
}

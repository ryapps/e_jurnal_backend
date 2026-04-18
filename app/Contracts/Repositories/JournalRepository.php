<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\JournalInterface;
use App\Models\Journal;
use Illuminate\Support\Facades\Storage;
use Illuminate\Pagination\LengthAwarePaginator;

class JournalRepository extends BaseRepository implements JournalInterface
{
    public function __construct(Journal $model)
    {
        $this->model = $model;
    }

    /*
    * Get journal by user
    *
    * @param mixed $id
    * @return mixed
    */
    public function getJournalByUser(mixed $id): mixed
    {
        return $this->model->with('sick.profile', 'permit.profile', 'alpha.profile', 'classroom')
        ->where('profile_id', $id)
        ->orderBy('date','DESC')
        ->get();
    }

    /*
    * Get journal by classroom
    *
    * @param mixed $classroom_id
    * @return mixed
    */
    public function getJournalByClassroom(mixed $classroom_id): mixed
    {
        return $this->model
            ->with('classroom')
            ->where('classroom_id', $classroom_id)
            ->get();
    }

    /*
    * Show journal
    *
    * @param mixed $id
    * @return mixed
    */
    public function show(mixed $id): mixed
    {
        return $this->model->with('sick.profile', 'permit.profile', 'alpha.profile', 'lesson.classroom')->find($id);
    }

    /*
    * Store journal
    *
    * @param array $data
    * @return mixed
    */
    public function store(array $data): mixed
    {
        $journal = $this->model->create($data);
        (array_key_exists('sick', $data)) ? $journal->attendances()->createMany($data['sick']) : null;
        (array_key_exists('permit', $data)) ? $journal->attendances()->createMany($data['permit']) : null;
        (array_key_exists('alpha', $data)) ? $journal->attendances()->createMany($data['alpha']) : null;

        return $journal;
    }

    /*
    * Update journal
    *
    * @param mixed $id
    * @param array $data
    * @return mixed
    */
    public function update(mixed $id, array $data): mixed
    {
        $journal = $this->model->find($id);
        $journal->update($data);
        $journal->attendances()->delete();

        (array_key_exists('sick', $data)) ? $journal->attendances()->createMany($data['sick']) : null;
        (array_key_exists('permit', $data)) ? $journal->attendances()->createMany($data['permit']) : null;
        (array_key_exists('alpha', $data)) ? $journal->attendances()->createMany($data['alpha']) : null;

        return $journal;
    }

    /*
    * Delete journal
    *
    * @param mixed $id
    * @return mixed
    */
    public function delete(mixed $id): mixed
    {
        try {
            $this->model->destroy($id);
            return true;
        } catch (\Throwable $th) {
            return false;
        }
    }

    /**
     * Export journal
     *
     * @param mixed $startDate
     * @param mixed $endDate
     *
     * @return mixed
     */
    public function exportJournal(mixed $startDate, mixed $endDate, mixed $classroomId): mixed
    {
        return $this->model
            ->with('classroom', 'lesson', 'sick.profile', 'permit.profile', 'alpha.profile')
            ->when($startDate, function ($query) use ($startDate) {
                $query->whereDate('date', '>=', $startDate);
            })
            ->when($endDate, function ($query) use ($endDate) {
                $query->whereDate('date', '<=', $endDate);
            })
            ->where('classroom_id', $classroomId)
            ->orderBy('lesson_id', 'asc')
            ->get();
    }

    /**
     * Delete export journal
     *
     * @param mixed $path
     *
     * @return mixed
     */
    public function deleteExportJournal(mixed $path): mixed
    {
        if (Storage::exists($path))
            return Storage::delete($path);

        return null;
    }

    public function getWhere(array $data): mixed
    {
        return $this->model->query()
        ->with('profile','lesson','classroom','permit.profile','sick.profile','alpha.profile')
        ->when(count($data) > 0, function ($query) use ($data){
            foreach($data as $index => $value){
                $query->where($index, $value);
            }
        });
    }

    public function getJournalSchool(array $ids, ?array $payload): mixed
    {
        $date = null;
        try{
            $date = $payload["date"];
        }catch(\Throwable $th){ }

        return $this->model->query()
        ->with('profile','lesson','classroom','permit.profile','sick.profile','alpha.profile')
        ->when($date, function ($query) use ($date){
            $query->whereDate('date', $date);
        })
        ->whereIn('profile_id',$ids);
    }

    // Get journal detail
    public function getDetail(mixed $id): mixed
    {
        return $this->model
            ->with([
                'classroom',
                'lesson',
                'sick.profile',
                'permit.profile',
                'alpha.profile',
            ])
            ->findOrFail($id);
    }

    // Get journal detail with attendance filtering
    public function getJournalDetail($journalId, ?string $search = null, ?string $status = null)
    {
        $journal = $this->model->findOrFail($journalId);

        $attendancesQuery = $journal->attendances()
            ->when($search, function ($q) use ($search) {
                $q->whereHas('profile', function ($profileQuery) use ($search) {
                    $profileQuery->where('name', 'like', "%{$search}%");
                });
            })
            ->when($status, function ($q) use ($status) {
                $q->where('status', $status);
            });

        $journal->attendances = $attendancesQuery->paginate(5);

        return $journal;
    }
}

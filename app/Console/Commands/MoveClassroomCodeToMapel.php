<?php

namespace App\Console\Commands;

use App\Models\Classroom;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class MoveClassroomCodeToMapel extends Command
{
    protected $signature = 'data:move-classroom-code';
    protected $description = 'Pindahkan code dari classroom ke mapel';
    protected $classroom;

    public function __construct(Classroom $classroom)
    {
        parent::__construct();
        $this->classroom = $classroom;
    }

    public function handle()
    {
        DB::beginTransaction();
        try {
            $classrooms = $this->classroom->with('lessons')
                ->whereNotNull('code')
                ->get();

            foreach ($classrooms as $classroom) {
                $lesson = $classroom->lessons->first();

                if ($lesson && empty($lesson->code)) {
                    $lesson->update([
                        'code' => $classroom->code,
                        'limit' => $classroom->limit
                    ]);
                }
            }

            DB::commit();
            $this->info('Pemindahan code selesai');
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->error($e->getMessage());
        }
    }
}

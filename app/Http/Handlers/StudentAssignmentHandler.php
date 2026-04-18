<?php
namespace App\Http\Handlers;

use App\Contracts\Interfaces\StudentAssignmentInterface;
use App\Services\LinkPreviewService;

class StudentAssignmentHandler
{
    protected $studentAssignment;
    protected $linkPreviewService;

    public function __construct(StudentAssignmentInterface $studentAssignment, LinkPreviewService $linkPreviewService)
    {
        $this->studentAssignment  = $studentAssignment;
        $this->linkPreviewService = $linkPreviewService;
    }

    public function addLink(array $data, $id)
    {
        $studentAssignment = $this->studentAssignment->show($id);

        if ($studentAssignment->status === 'COMPLETED') {
            throw new \Exception("Tugas Sudah Di Kumpulkan");
        }

        $link    = $this->studentAssignment->createLink($data, $id);
        $preview = $this->linkPreviewService->getPreview($link->link);

        $link->update([
            'preview_title'       => $preview['title'] ?? null,
            'preview_image'       => $preview['image'] ?? null,
            'preview_description' => $preview['description'] ?? null,
            'preview_fetched_at'  => now(),
        ]);

        return $link;
    }

    public function submit($id)
    {
        $studentAssignment = $this->studentAssignment->showWithLinks($id);

        if ($studentAssignment->links->isEmpty()) {
            throw new \Exception('Minimal 1 link harus disertakan');
        }

        $studentAssignment->update([
            'status' => 'COMPLETED',
        ]);
    }

    public function grade(array $data, string $id)
    {
        $studentAssignment = $this->studentAssignment->show($id);

        if ($studentAssignment->status !== 'COMPLETED') {
            throw new \Exception('Tugas belum dikumpulkan');
        }
        return $this->studentAssignment->update($id, $data);
    }

    //Lihat data detail dari id untuk student assignment
  public function handleDetailAssignment(string $id)
{
    $assignment = $this->studentAssignment->showWithLinks($id);

    if (! $assignment) {
        throw new \Exception('Data tidak ditemukan', 404);
    }

    return $assignment; 
}
}

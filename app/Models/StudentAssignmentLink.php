<?php
namespace App\Models;

use App\Traits\HasFormattedTimestamps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentAssignmentLink extends Model
{
    use HasFactory, HasUuids, SoftDeletes, HasFormattedTimestamps;

    public $incrementing = false;
    public $keyType = 'string';
    protected $fillable = [
        'student_assignment_id',
        'link',
        'preview_title',
        'preview_image',
        'preview_description',
        'preview_fetched_at',
    ];


    public function studentAssignment()
    {
        return $this->belongsTo(StudentAssignment::class);
    }
}

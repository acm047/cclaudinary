<?php

namespace App\Models;

use App\Models\Concerns\HasApiQueries;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Course_teacher extends Model
{
    use HasApiQueries;

    protected $table = 'course_teacher';

    protected $fillable = ['course_id', 'teacher_id'];

    protected $allowIncluded = ['course', 'teacher', 'course.area', 'teacher.area', 'course.trainingCenter'];

    protected $allowFilter = ['id', 'course_id', 'teacher_id'];

    protected $allowSort = ['id', 'course_id', 'teacher_id'];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }
}

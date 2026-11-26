<?php

namespace App\Models;

use App\Models\Concerns\HasApiQueries;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Apprentice extends Model
{
    use HasApiQueries;

    protected $fillable = ['name', 'email', 'cell_number', 'course_id', 'computer_id'];

    protected $allowIncluded = ['course', 'computer', 'course.teachers', 'course.area'];

    protected $allowFilter = ['id', 'name', 'email', 'cell_number', 'course_id', 'computer_id'];

    protected $allowSort = ['id', 'name', 'email', 'cell_number'];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function computer(): BelongsTo
    {
        return $this->belongsTo(Computer::class);
    }
}

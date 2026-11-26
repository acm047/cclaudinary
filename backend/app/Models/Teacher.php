<?php

namespace App\Models;

use App\Models\Concerns\HasApiQueries;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Teacher extends Model
{
    use HasApiQueries;

    protected $fillable = ['name', 'email', 'area_id', 'training_center_id'];

    protected $allowIncluded = ['area', 'trainingCenter', 'courses', 'courses.apprentices'];

    protected $allowFilter = ['id', 'name', 'email', 'area_id', 'training_center_id'];

    protected $allowSort = ['id', 'name', 'email'];

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function trainingCenter(): BelongsTo
    {
        return $this->belongsTo(Training_center::class, 'training_center_id');
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'course_teacher', 'teacher_id', 'course_id');
    }
}

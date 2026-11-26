<?php

namespace App\Models;

use App\Models\Concerns\HasApiQueries;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    use HasApiQueries;

    protected $fillable = ['course_number', 'day', 'area_id', 'training_center_id'];

    protected $allowIncluded = [
        'area', 'trainingCenter', 'teachers', 'apprentices', 'apprentices.computer', 'courseTeachers',
    ];

    protected $allowFilter = ['id', 'course_number', 'day', 'area_id', 'training_center_id'];

    protected $allowSort = ['id', 'course_number', 'day'];

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function trainingCenter(): BelongsTo
    {
        return $this->belongsTo(Training_center::class, 'training_center_id');
    }

    public function teachers(): BelongsToMany
    {
        return $this->belongsToMany(Teacher::class, 'course_teacher', 'course_id', 'teacher_id');
    }

    public function apprentices(): HasMany
    {
        return $this->hasMany(Apprentice::class);
    }

    public function courseTeachers(): HasMany
    {
        return $this->hasMany(Course_teacher::class);
    }
}

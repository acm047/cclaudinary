<?php

namespace App\Models;

use App\Models\Concerns\HasApiQueries;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Training_center extends Model
{
    use HasApiQueries;

    protected $table = 'training_centers';

    protected $fillable = ['name', 'location'];

    protected $allowIncluded = ['teachers', 'courses', 'courses.teachers', 'courses.apprentices'];

    protected $allowFilter = ['id', 'name', 'location'];

    protected $allowSort = ['id', 'name', 'location'];

    public function teachers(): HasMany
    {
        return $this->hasMany(Teacher::class);
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }
}

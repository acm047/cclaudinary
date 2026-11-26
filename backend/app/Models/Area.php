<?php

namespace App\Models;

use App\Models\Concerns\HasApiQueries;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Area extends Model
{
    use HasApiQueries;

    protected $fillable = ['name'];

    protected $allowIncluded = ['teachers', 'courses', 'courses.teachers', 'courses.apprentices'];

    protected $allowFilter = ['id', 'name'];

    protected $allowSort = ['id', 'name'];

    public function teachers(): HasMany
    {
        return $this->hasMany(Teacher::class);
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }
}

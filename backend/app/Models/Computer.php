<?php

namespace App\Models;

use App\Models\Concerns\HasApiQueries;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Computer extends Model
{
    use HasApiQueries;

    protected $fillable = ['number', 'brand'];

    protected $allowIncluded = ['apprentices', 'apprentices.course'];

    protected $allowFilter = ['id', 'number', 'brand'];

    protected $allowSort = ['id', 'number', 'brand'];

    public function apprentices(): HasMany
    {
        return $this->hasMany(Apprentice::class);
    }
}

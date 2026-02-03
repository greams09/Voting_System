<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    protected $fillable = [
        'name',
        'description',
        'max_vote',
        'status',
        'sort_order'
    ];

    /**
     * Casts
     * @var array
     */
    protected $casts = [
        'status' => 'boolean',
    ];

    /**
     * Scope to order by sort_order then name
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function candidates()
    {
        return $this->hasMany(Candidate::class);
    }
}



<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Candidate extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'fullname',
        'position',
        'position_id',
        'photo',
        'bio',
        'department',
        'year_level',
        'status',
        'campaign_slogan',
        'platform',
        'email',
        'phone'
    ];

    protected $attributes = [
        'status' => 'active',
        'year_level' => 1,
        'department' => 'General'
    ];

    protected $casts = [
        'platform' => 'array'
    ];

public function getPhotoUrlAttribute()
{
    if ($this->photo) {
        // images are stored under storage/app/public/candidates -> public/storage/candidates
        return asset('storage/candidates/' . rawurlencode($this->photo));
    }

    return asset('images/default-candidate.png');
}


    public function getFormattedStatusAttribute()
    {
        return ucfirst($this->status);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    public function scopeByPosition($query, $position)
    {
        return $query->where('position', $position);
    }

    // Relationships
    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function voteCount()
    {
        return $this->votes()->count();
    }
    
}
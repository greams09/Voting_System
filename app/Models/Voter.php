<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Voter extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'voter_id',
        'fullname',
        'barcode',
        'status',
        'has_voted',
        'email',
        'phone',
        'course',
        'year_level',
        'birth_date',
        'sex',
        'branch',
        'reg_type'
    ];

    // Default values
    protected $attributes = [
        // align default status with migration which uses not_voted/voted
        'status' => 'not_voted',
        'barcode' => null,
        'has_voted' => false,
    ];

    protected $casts = [
        'birth_date' => 'date',
        'has_voted' => 'boolean',
    ];

    // Accessor for formatted status
    public function getFormattedStatusAttribute()
    {
        return ucfirst($this->status);
    }

    // Scope for active voters
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // Scope for pending voters
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    // Scope for inactive voters
    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    // Generate barcode if not exists
    public function generateBarcode()
    {
        if (!$this->barcode) {
            $this->barcode = 'VOT' . str_pad($this->id, 7, '0', STR_PAD_LEFT) . rand(100, 999);
            $this->save();
        }
        return $this->barcode;
    }
}
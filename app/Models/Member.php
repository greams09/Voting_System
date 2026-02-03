<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'member_id',
        'first_name',
        'middle_name',
        'last_name',
        'suffix',
        'gender',
        'birth_date',
        'contact_number',
        'email',
        'address',
        'city',
        'province',
        'zip_code',
        'membership_type',
        'date_joined',
        'membership_status',
        'committee',
        'position',
        'profile_image',
        'emergency_contact_name',
        'emergency_contact_number',
        'skills',
        'interests',
        'remarks'
    ];

    protected $casts = [
        'birth_date' => 'date',
        'date_joined' => 'date',
        'skills' => 'array',
        'interests' => 'array'
    ];

    protected $appends = [
        'full_name',
        'age',
        'membership_duration'
    ];

    // Accessors
    public function getFullNameAttribute()
    {
        $name = $this->first_name;
        
        if ($this->middle_name) {
            $name .= ' ' . $this->middle_name;
        }
        
        $name .= ' ' . $this->last_name;
        
        if ($this->suffix) {
            $name .= ' ' . $this->suffix;
        }
        
        return $name;
    }

    public function getAgeAttribute()
    {
        if (!$this->birth_date) {
            return null;
        }
        
        return $this->birth_date->age;
    }

    public function getMembershipDurationAttribute()
    {
        if (!$this->date_joined) {
            return null;
        }
        
        return $this->date_joined->diffForHumans();
    }

    public function getProfileImageUrlAttribute()
    {
        if ($this->profile_image) {
            return asset('storage/members/' . $this->profile_image);
        }
        
        // Generate default avatar based on gender
        $avatarColor = $this->gender == 'female' ? 'pink' : 'blue';
        return "https://ui-avatars.com/api/?name=" . urlencode($this->full_name) . "&color=FFFFFF&background=4caf50&size=200";
    }

    public function getFormattedAddressAttribute()
    {
        $address = '';
        
        if ($this->address) {
            $address .= $this->address . ', ';
        }
        
        if ($this->city) {
            $address .= $this->city . ', ';
        }
        
        if ($this->province) {
            $address .= $this->province . ' ';
        }
        
        if ($this->zip_code) {
            $address .= $this->zip_code;
        }
        
        return trim($address, ', ');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('membership_status', 'active');
    }

    public function scopeInactive($query)
    {
        return $query->where('membership_status', 'inactive');
    }

    public function scopeSuspended($query)
    {
        return $query->where('membership_status', 'suspended');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('membership_type', $type);
    }

    public function scopeByCommittee($query, $committee)
    {
        return $query->where('committee', $committee);
    }

    // Methods
    public function generateMemberId()
    {
        if (!$this->member_id) {
            $year = date('Y');
            $sequence = Member::whereYear('created_at', $year)->count() + 1;
            $this->member_id = 'MEM-' . $year . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);
            $this->save();
        }
        
        return $this->member_id;
    }

    public function activate()
    {
        $this->membership_status = 'active';
        $this->save();
        
        return $this;
    }

    public function deactivate()
    {
        $this->membership_status = 'inactive';
        $this->save();
        
        return $this;
    }

    public function suspend()
    {
        $this->membership_status = 'suspended';
        $this->save();
        
        return $this;
    }

    // Relationships
    public function votes()
    {
        return $this->hasMany(Vote::class, 'voter_id', 'member_id');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tenant extends Model
{
    //
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 
        'gender', 
        'identity_number', 
        'occupation', 
        'origin_address',
        'emergency_name', 
        'emergency_phone', 'photo',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function leases()
    {
        return $this->hasMany(Lease::class);
    }

    public function activeLease()
    {
        return $this->hasOne(Lease::class)->where('status', 'active');
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }
}

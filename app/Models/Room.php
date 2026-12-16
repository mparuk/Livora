<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Room extends Model
{
    //
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'number', 
        'floor',
        'type', 
        'price', 
        'size', 
        'status', 
        'description', 
        'photo',
    ];

    protected function casts(): array
    {
        return ['price' => 'decimal:2'];
    }

    public function facilities()
    {
        return $this->belongsToMany(Facility::class, 'facility_room');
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

    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }
}

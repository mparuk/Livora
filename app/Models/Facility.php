<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Facility extends Model
{
    //
    use HasFactory;
    protected $fillable = [
        'name', 
        'icon', 
        'description'
    ];

    public function rooms()
    {
        return $this->belongsToMany(Room::class, 'facility_room');
    }
}

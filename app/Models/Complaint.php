<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Complaint extends Model
{
    //
    use HasFactory;
    protected $fillable = [
        'tenant_id', 
        'room_id', 
        'category', 
        'title', 
        'description', 
        'photo',
        'status', 
        'admin_response', 
        'responded_by', 
        'resolved_at',
    ];

    protected function casts(): array
    {
        return ['resolved_at' => 'datetime'];
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class)->withTrashed();
    }

    public function room()
    {
        return $this->belongsTo(Room::class)->withTrashed();
    }

    public function responder()
    {
        return $this->belongsTo(User::class, 'responded_by');
    }
}

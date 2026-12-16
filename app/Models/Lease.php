<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lease extends Model
{
    //
    use HasFactory;
    protected $fillable = [
        'tenant_id', 
        'room_id', 
        'start_date', 
        'end_date', 
        'monthly_price',
        'deposit', 
        'due_day', 
        'status', 
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'monthly_price' => 'decimal:2',
            'deposit' => 'decimal:2',
        ];
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class)->withTrashed();
    }

    public function room()
    {
        return $this->belongsTo(Room::class)->withTrashed();
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function scopeActive($query) //kalau di laptop kalian muncul pesan warna biru di baris ini, itu aman saja ya biarin
    {
        return $query->where('status', 'active');
    }
}

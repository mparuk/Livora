<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Announcement extends Model
{
    //
    use HasFactory;
    protected $fillable = [
        'created_by', 
        'title', 
        'content', 
        'is_pinned', 
        'published_at', 
        'expired_at',
    ];

    protected function casts(): array
    {
        return [
            'is_pinned' => 'boolean',
            'published_at' => 'datetime',
            'expired_at' => 'datetime',
        ];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeActive($query) //kalau di laptop kalian muncul pesan warna biru di baris ini, itu aman saja ya biarin
    {
        return $query
            ->where(fn ($q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()))
            ->where(fn ($q) => $q->whereNull('expired_at')->orWhere('expired_at', '>', now()));
    }
}

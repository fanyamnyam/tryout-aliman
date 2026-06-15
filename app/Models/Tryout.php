<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; // Tambahkan ini

class Tryout extends Model
{
    protected $fillable = [
        'title',
        'code',
        'token',
        'schedule',
        'duration',
        'subject',
        'created_by',
        'status'
    ];

    /**
     * Relasi ke model Question (Satu Tryout punya banyak Soal)
     */
    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }
    
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    protected $casts = [
        'schedule' => 'datetime',
    ];
}
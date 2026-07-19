<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Tryout extends Model
{
    protected $fillable = [
        'title',
        'code',
        'token',
        'schedule',
        'duration',
        'subject',
        'anti_cheat',
        'created_by',
        'status'
    ];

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
        'anti_cheat' => 'boolean',
    ];

    // CEK APAKAH TRYOUT SUDAH SELESAI
    public function isFinished()
    {
        return now()->greaterThanOrEqualTo(
            Carbon::parse($this->schedule)
                ->addMinutes($this->duration)
        );
    }
}
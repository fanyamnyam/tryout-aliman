<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory; // Opsional tapi disarankan ada

    protected $fillable = [
        'tryout_id', 
        'question', 
        'explanation', 
        'order', 
        'question_image', 
        'explanation_image',
        'type',             // 🔥 Tambahan dari sistem soal dinamis
        'options',          // 🔥 Kolom JSON
        'correct_answer',   // 🔥 Kolom JSON
    ];

    // 🔥 Beritahu Laravel kalau options dan correct_answer itu berbentuk Array/JSON
    protected $casts = [
        'options' => 'array',
        'correct_answer' => 'array',
    ];

    // 🔥 Memperbarui jam updated_at di tabel tryout setiap kali soal diubah
    protected $touches = ['tryout'];

    // Relasi ke tabel tryout (TETAP AMAN)
    public function tryout()
    {
        return $this->belongsTo(Tryout::class);
    }

}
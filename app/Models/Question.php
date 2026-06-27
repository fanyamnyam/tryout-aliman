<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'tryout_id', 
        'question', 
        'explanation', 
        'order', 
        'question_image', 
        'explanation_image',
        'type',
        'options',
        'correct_answer',
    ];

    /**
     * 🔥 CASTING: Mengubah JSON di database menjadi array PHP.
     * Jika database null, Laravel akan otomatis mengembalikan [] (array kosong)
     */
    protected $casts = [
        'options' => 'array',
        'correct_answer' => 'array',
    ];

    // Memperbarui jam updated_at di tabel tryout setiap kali soal diubah
    protected $touches = ['tryout'];

    public function tryout()
    {
        return $this->belongsTo(Tryout::class);
    }
}
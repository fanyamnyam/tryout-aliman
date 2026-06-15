<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Option extends Model
{
    protected $fillable = [
    'question_id',
    'option_label',
    'option_text',
    'option_image',
    'is_correct'
];
    public function question()
        {
            return $this->belongsTo(\App\Models\Question::class);
        }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Flashcard extends Model
{
    use HasFactory;

    protected $fillable = [
        'flashcard_set_id',
        'question',
        'answer',
    ];

    public function set(): BelongsTo
    {
        return $this->belongsTo(FlashcardSet::class, 'flashcard_set_id');
    }
}



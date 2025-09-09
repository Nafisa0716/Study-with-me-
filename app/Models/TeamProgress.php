<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamProgress extends Model
{
    protected $fillable = [
        'team_id', 'quizzes_completed', 'notes_shared', 'pomodoro_sessions', 'badges'
    ];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}

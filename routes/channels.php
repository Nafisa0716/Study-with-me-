<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('sessions.{sessionId}', function ($user, $sessionId) {
    /** @var \App\Models\User $user */
    return \App\Models\StudySession::whereKey($sessionId)
        ->whereHas('participants', fn($q) => $q->whereKey($user->id))
        ->exists();
});



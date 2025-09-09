<?php

namespace App\Events;

use App\Models\PomodoroSession;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PomodoroUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public PomodoroSession $pomodoro)
    {
    }

    public function broadcastOn(): Channel
    {
        return new PrivateChannel('sessions.'.$this->pomodoro->study_session_id);
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->pomodoro->id,
            'status' => $this->pomodoro->status,
            'work_minutes' => $this->pomodoro->work_minutes,
            'break_minutes' => $this->pomodoro->break_minutes,
            'started_by' => $this->pomodoro->started_by,
            'started_at' => optional($this->pomodoro->started_at)->toISOString(),
            'paused_at' => optional($this->pomodoro->paused_at)->toISOString(),
            'completed_at' => optional($this->pomodoro->completed_at)->toISOString(),
        ];
    }
}



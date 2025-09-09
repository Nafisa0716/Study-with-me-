<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;

class WhiteboardUpdated implements ShouldBroadcast
{
    use Dispatchable, SerializesModels;

    public $x;
    public $y;
    public $color;

    public function __construct($x, $y, $color)
    {
        $this->x = $x;
        $this->y = $y;
        $this->color = $color;
    }

    public function broadcastOn()
    {
        return new Channel('whiteboard-channel');
    }

    public function broadcastAs()
    {
        return 'draw-event';
    }
}


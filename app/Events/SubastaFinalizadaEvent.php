<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SubastaFinalizadaEvent implements ShouldBroadcast
{
    public $subasta;

    public function __construct(Subasta $subasta)
    {
        $this->subasta = $subasta->load('ganador');
    }

    public function broadcastOn()
    {
        return new Channel('subasta-' . $this->subasta->id);
    }
}

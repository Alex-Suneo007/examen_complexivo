<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NuevaOfertaEvent implements ShouldBroadcast
{
    public $oferta;

    public function __construct($oferta)
    {
        $this->oferta = $oferta->load('usuario');
    }

    public function broadcastOn()
    {
        return new Channel('subasta-'.$this->oferta->subasta_id);
    }
}


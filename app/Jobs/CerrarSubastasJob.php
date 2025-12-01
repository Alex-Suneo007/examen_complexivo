<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class CerrarSubastasJob implements ShouldQueue
{
    public function handle()
    {
        $subastas = Subasta::where('estado', 'activa')
            ->where('fin', '<=', now())->get();

        foreach ($subastas as $s) {
            $ganador = $s->ofertas()->latest()->first();

            $s->update([
                'estado' => 'finalizada',
                'ganador_id' => $ganador?->user_id
            ]);

            broadcast(new SubastaFinalizadaEvent($s));
        }
    }
}


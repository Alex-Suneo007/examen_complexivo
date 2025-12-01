<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subasta; 

class OfertaController extends Controller
{
    public function store(OfertaRequest $request, $subastaId)
    {
        $subasta = Subasta::findOrFail($subastaId);

        if ($subasta->estado !== 'activa') {
            return response()->json(['error' => 'La subasta no está activa.'], 422);
        }

        $oferta = Oferta::create([
            'subasta_id' => $subasta->id,
            'user_id' => auth()->id(),
            'monto' => $request->monto
        ]);

        broadcast(new NuevaOfertaEvent($oferta))->toOthers();

        return $oferta;
    }
}


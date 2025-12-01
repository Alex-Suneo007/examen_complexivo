<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subasta; 

class SubastaController extends Controller
{
    public function store(SubastaRequest $request)
    {
        $subasta = Subasta::create($request->validated());

        return response()->json($subasta, 201);
    }

    public function show($id)
    {
        return Subasta::with(['lote','ofertas.usuario'])->findOrFail($id);
    }
}


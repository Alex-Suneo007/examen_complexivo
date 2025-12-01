<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subasta; 

class LoteController extends Controller
{
    public function store(LoteRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();

        $lote = Lote::create($data);

        return response()->json($lote, 201);
    }
}


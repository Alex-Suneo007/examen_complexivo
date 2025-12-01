<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubastaRequest extends FormRequest
{
    public function rules()
    {
        return [
            'lote_id' => 'required|exists:lotes,id',
            'precio_base' => 'required|numeric|min:1',
            'inicio' => 'required|date|after:now',
            'fin' => 'required|date|after:inicio',
        ];
    }
}

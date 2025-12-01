<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoteRequest extends FormRequest
{
    public function rules()
    {
        return [
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'cantidad' => 'required|numeric|min:1',
            'unidad' => 'required|string',
            'imagen' => 'nullable|image|max:2048',
        ];
    }
}

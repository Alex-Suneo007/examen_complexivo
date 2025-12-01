<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OfertaRequest extends FormRequest
{
    public function rules()
    {
        $subastaId = $this->route('id');
        $subasta = Subasta::find($subastaId);
        $montoMinimo = $subasta ? optional($subasta->ofertaActual)->monto ?? $subasta->precio_base : 0;

        return [
            'monto' => "required|numeric|min:" . ($montoMinimo + 1),
        ];
    }

    public function messages()
    {
        return [
            'monto.min' => 'La oferta debe ser mayor a la oferta actual.',
        ];
    }
}

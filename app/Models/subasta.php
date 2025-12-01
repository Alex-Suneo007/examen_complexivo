<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subasta extends Model
{
    protected $fillable = ['lote_id','precio_base','inicio','fin','estado','ganador_id'];

    public function lote() {
        return $this->belongsTo(Lote::class);
    }

    public function ofertas() {
        return $this->hasMany(Oferta::class);
    }

    public function ganador() {
        return $this->belongsTo(User::class, 'ganador_id');
    }

    public function ofertaActual() {
        return $this->hasOne(Oferta::class)->latestOfMany();
    }
}


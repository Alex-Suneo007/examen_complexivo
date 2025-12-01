<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Oferta extends Model
{
    protected $fillable = ['subasta_id','user_id','monto'];

    public function usuario() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function subasta() {
        return $this->belongsTo(Subasta::class);
    }
}

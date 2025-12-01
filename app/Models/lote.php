<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lote extends Model
{
    protected $fillable = ['user_id','nombre','descripcion','imagen','cantidad','unidad'];

    public function productor() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function subasta() {
        return $this->hasOne(Subasta::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complejo extends Model
{
    use HasFactory;

    // ESTA ES LA CLAVE: Desactivamos la protección contra asignación masiva
    protected $guarded = [];

    // Relación con las pistas
    public function pistas()
    {
        return $this->hasMany(Pista::class);
    }
}
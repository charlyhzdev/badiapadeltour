<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    use HasFactory;

    // AÑADE ESTO
    protected $fillable = [
        'user_id',
        'pista_id',
        'fecha_reserva',
        'hora_inicio',
        'hora_fin',
        'precio_total',
        'estado',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pista()
    {
        return $this->belongsTo(Pista::class);
    }
}
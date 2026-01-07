<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    use HasFactory;

    // ProtecciÃ³n contra asignaciÃ³n masiva
    protected $guarded = ['id', 'created_at', 'updated_at'];

    /**
     * Obtiene el usuario asociado a la reserva
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        // Devuelve el usuario asociado; si falta, evita romper la vista
        return $this->belongsTo(User::class)->withDefault();
    }

    /**
     * Obtiene la pista asociada a la reserva
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function pista()
    {
        // Devuelve la pista asociada; si falta, evita lanzar excepción
        return $this->belongsTo(Pista::class)->withDefault();
    }

    /**
     * Calcula el costo total de la reserva
     * @return float
     */
    public function calcularCostoTotal()
    {
        $duracion = $this->duracion_horas ?? 1;
        // Usar precio_hora de la pista; si no existe, caer a 0
        $tarifa = $this->pista?->precio_hora ?? 0;
        
        return $duracion * $tarifa;
    }
}

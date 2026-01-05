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
        if (!$this->user_id) {
            throw new \Exception('Reserva debe estar asociada a un usuario');
        }
        return $this->belongsTo(User::class);
    }

    /**
     * Obtiene la pista asociada a la reserva
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function pista()
    {
        if (!$this->pista_id) {
            throw new \Exception('Reserva debe estar asociada a una pista');
        }
        return $this->belongsTo(Pista::class);
    }

    /**
     * Calcula el costo total de la reserva
     * @return float
     */
    public function calcularCostoTotal()
    {
        $duracion = $this->duracion_horas ?? 1;
        $tarifa = $this->pista->tarifa_horaria ?? 0;
        
        return $duracion * $tarifa;
    }
}

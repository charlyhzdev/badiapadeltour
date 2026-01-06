<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TournamentRanking extends Model
{
    use HasFactory;

    protected $guarded = ['id', 'created_at', 'updated_at'];

    /**
     * Obtiene el usuario
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Actualiza el ranking del usuario
     */
    public static function actualizarRanking($userId, $puntos, $gano = false)
    {
        $ranking = self::firstOrCreate(['user_id' => $userId]);
        $ranking->increment('puntos_totales', $puntos);
        $ranking->increment('torneos_jugados');
        if ($gano) {
            $ranking->increment('torneos_ganados');
        }
        return $ranking;
    }

    /**
     * Recalcula las posiciones globales
     */
    public static function recalcularPosiciones()
    {
        $rankings = self::orderBy('puntos_totales', 'desc')->get();
        foreach ($rankings as $index => $ranking) {
            $ranking->update(['posicion_global' => $index + 1]);
        }
    }
}

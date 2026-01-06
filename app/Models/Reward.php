<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reward extends Model
{
    use HasFactory;

    protected $guarded = ['id', 'created_at', 'updated_at'];

    /**
     * Verifica si la recompensa está disponible
     */
    public function estaDisponible()
    {
        return $this->activo && $this->stock > 0;
    }

    /**
     * Canjea una recompensa para un usuario
     */
    public function canjear(User $user)
    {
        if (!$this->estaDisponible()) {
            throw new \Exception('La recompensa no está disponible');
        }

        if ($user->puntos < $this->costo_puntos) {
            throw new \Exception('Puntos insuficientes');
        }

        $user->decrement('puntos', $this->costo_puntos);
        $this->decrement('stock');

        return true;
    }

    /**
     * Scope para recompensas activas
     */
    public function scopeActivas($query)
    {
        return $query->where('activo', true)->where('stock', '>', 0);
    }
}

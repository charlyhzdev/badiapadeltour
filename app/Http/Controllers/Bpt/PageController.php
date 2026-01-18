<?php

namespace App\Http\Controllers\Bpt;

use App\Http\Controllers\Controller;
use App\Models\Complejo;
use App\Models\Pista;
use App\Models\Reserva;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $complejos = Complejo::with('pistas')->get();
        
        // Estadísticas dinámicas desde la base de datos
        $stats = [
            'pistas' => Pista::count(),
            'usuarios' => \App\Models\User::count(),
            'complejos' => Complejo::count(),
            'reservas' => Reserva::count(),
        ];
        
        return view('welcome', compact('complejos', 'stats'));
    }

    public function contacto()
    {
        return view('contacto');
    }
}
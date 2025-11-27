<?php

namespace App\Http\Controllers;

use App\Models\Complejo;
use App\Models\Pista;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Página Principal (Home)
     * Muestra los clubes/complejos activos.
     */
    public function home()
    {
        // Recuperamos solo los complejos que estén marcados como activos
        $complejos = Complejo::where('activo', true)->get();
        
        // Enviamos la variable $complejos a la vista 'welcome'
        return view('welcome', compact('complejos'));
    }

    /**
     * Listado de Pistas
     * Muestra todas las pistas disponibles para reservar.
     */
    public function pistas()
    {
        // Recuperamos las pistas disponibles e incluimos la info de su complejo
        $pistas = Pista::with('complejo')
                    ->where('disponible', true)
                    ->get();

        // Enviamos la variable $pistas a la vista 'pistas.index'
        return view('pistas.index', compact('pistas'));
    }
}
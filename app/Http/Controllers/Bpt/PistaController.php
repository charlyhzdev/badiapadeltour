<?php

namespace App\Http\Controllers\Bpt;

use App\Http\Controllers\Controller;
use App\Models\Pista;
use App\Models\Complejo;
use Illuminate\Http\Request;

class PistaController extends Controller
{
    public function index(Request $request)
    {
        $complejos = Complejo::all();
        
        // Construir query con filtros
        $query = Pista::with('complejo');
        
        // Filtro por complejo
        if ($request->filled('complejo_id')) {
            $query->where('complejo_id', $request->complejo_id);
        }
        
        // Filtro por tipo (indoor/outdoor)
        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }
        
        // Filtro por precio máximo
        if ($request->filled('precio_max')) {
            $query->where('precio_hora', '<=', $request->precio_max);
        }
        
        // Filtro por apta para dobles
        if ($request->filled('dobles') && $request->dobles == '1') {
            $query->where('es_dobles', true);
        }
        
        $pistas = $query->get();
        
        // Obtener complejo específico si se está filtrando
        $complejo = $request->filled('complejo_id') 
            ? Complejo::find($request->complejo_id) 
            : null;
        
        return view('pistas.index', compact('pistas', 'complejo', 'complejos'));
    }

    public function detalle($id)
    {
        $pista = Pista::with('complejo')->findOrFail($id);
        
        // Imágenes de ejemplo para la pista
        $images = [
            'https://images.unsplash.com/photo-1551698618-1dfe5d97d256?w=800', // Pista de pádel
            'https://images.unsplash.com/photo-1574629810360-7efbbe195018?w=800', // Otra pista
            'https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?w=800', // Más pistas
        ];
        
        return view('pistas.detalle', compact('pista', 'images'));
    }
}

<?php

namespace App\Http\Controllers\Bpt;

use App\Http\Controllers\Controller;
use App\Models\Complejo;
use Illuminate\Http\Request;

class ComplejoController extends Controller
{
    public function index(Request $request)
    {
        // Construir query con filtros
        $query = Complejo::withCount('pistas');
        
        // Filtro de búsqueda por nombre o dirección
        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function($q) use ($buscar) {
                $q->where('nombre', 'like', '%' . $buscar . '%')
                  ->orWhere('direccion', 'like', '%' . $buscar . '%');
            });
        }
        
        $complejos = $query->get();
        
        return view('complejos.index', compact('complejos'));
    }
}

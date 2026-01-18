<?php

namespace App\Http\Controllers\Bpt;

use App\Http\Controllers\Controller;
use App\Models\Tienda\Categoria;
use App\Models\Tienda\Producto;

class TiendaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::withCount('productos')->orderBy('orden')->get();
        $destacados = Producto::where('destacado', true)
            ->with('categoria')
            ->take(8)
            ->get();
        $novedades = Producto::where('novedad', true)
            ->with('categoria')
            ->take(4)
            ->get();
        
        return view('tienda.index', compact('categorias', 'destacados', 'novedades'));
    }
}

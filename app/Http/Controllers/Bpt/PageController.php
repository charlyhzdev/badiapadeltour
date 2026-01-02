<?php

namespace App\Http\Controllers\Bpt;

use App\Http\Controllers\Controller;
use App\Models\Complejo;
use App\Models\Pista;
use App\Models\Reserva;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    public function home()
    {
        $complejos = Complejo::all();
        
        // Imágenes de ejemplo para los complejos
        $complexImages = [
            'https://images.unsplash.com/photo-1554068865-24cecd4e34b8?w=500',
            'https://images.unsplash.com/photo-1622163642998-1ea32b0bbc67?w=500',
            'https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?w=500',
        ];
        
        return view('welcome', compact('complejos', 'complexImages'));
    }

    public function tienda()
    {
        $categorias = \App\Models\Tienda\Categoria::withCount('productos')->orderBy('orden')->get();
        $destacados = \App\Models\Tienda\Producto::where('destacado', true)
            ->with('categoria')
            ->take(8)
            ->get();
        $novedades = \App\Models\Tienda\Producto::where('novedad', true)
            ->with('categoria')
            ->take(4)
            ->get();
        
        return view('tienda.index', compact('categorias', 'destacados', 'novedades'));
    }

    public function complejos()
    {
        $complejos = Complejo::all();
        return view('complejos.index', compact('complejos'));
    }

    public function pistas()
    {
        $pistas = Pista::with('complejo')->get();
        return view('pistas.index', compact('pistas'));
    }

    public function pistaDetalle($id)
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

    public function reservarFormulario($pistaId)
    {
        $pista = Pista::with('complejo')->findOrFail($pistaId);
        return view('reservas.crear', compact('pista'));
    }

    public function guardarReserva(Request $request, $pistaId)
    {
        $validated = $request->validate([
            'fecha' => 'required|date',
            'hora_inicio' => 'required',
            'hora_fin' => 'required',
        ]);

        Reserva::create([
            'user_id' => Auth::id(),
            'pista_id' => $pistaId,
            'fecha' => $validated['fecha'],
            'hora_inicio' => $validated['hora_inicio'],
            'hora_fin' => $validated['hora_fin'],
        ]);

        return redirect()->route('reservas.mis-reservas')->with('success', 'Reserva creada exitosamente');
    }

    public function contacto()
    {
        return view('contacto');
    }

    public function contacto()
    {
        return view('contacto');
    }
}
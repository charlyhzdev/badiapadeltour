<?php

namespace App\Http\Controllers\Tienda;

use App\Http\Controllers\Controller;
use App\Models\Tienda\Producto;
use Illuminate\Http\Request;

class CarritoController extends Controller
{
    public function index()
    {
        $carrito = session()->get('carrito', []);
        return view('tienda.carrito.index', compact('carrito'));
    }

    public function add($id)
    {
        $producto = Producto::findOrFail($id);
        
        if ($producto->stock <= 0) {
            return redirect()->back()->with('error', 'Producto sin stock disponible');
        }
        
        $carrito = session()->get('carrito', []);

        if (isset($carrito[$id])) {
            // Verificar que no se exceda el stock
            if ($carrito[$id]['cantidad'] >= $producto->stock) {
                return redirect()->back()->with('error', "Stock máximo alcanzado para {$producto->nombre} ({$producto->stock} unidades)");
            }
            $carrito[$id]['cantidad']++;
        } else {
            $carrito[$id] = [
                'nombre' => $producto->nombre,
                'precio' => $producto->precio,
                'cantidad' => 1,
                'imagen' => $producto->imagen
            ];
        }

        session()->put('carrito', $carrito);
        return redirect()->back()->with('success', '✓ Producto añadido al carrito');
    }

    public function remove($id)
    {
        $carrito = session()->get('carrito', []);
        
        if (isset($carrito[$id])) {
            unset($carrito[$id]);
            session()->put('carrito', $carrito);
        }
        
        return redirect()->route('tienda.carrito')->with('success', 'Producto eliminado del carrito');
    }

    public function updateQuantity(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);
        $carrito = session()->get('carrito', []);
        
        if (isset($carrito[$id])) {
            $cantidad = max(1, intval($request->cantidad ?? $request->input('cantidad')));
            
            // Verificar que no se exceda el stock disponible
            if ($cantidad > $producto->stock) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'error' => "Stock insuficiente para {$producto->nombre}. Solo quedan {$producto->stock} unidades"
                    ], 422);
                }
                return redirect()->route('tienda.carrito')
                    ->with('error', "Stock insuficiente para {$producto->nombre}. Solo quedan {$producto->stock} unidades");
            }
            
            $carrito[$id]['cantidad'] = $cantidad;
            session()->put('carrito', $carrito);
            
            // Si es petición JSON, devolver respuesta JSON
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'cantidad' => $cantidad,
                    'mensaje' => 'Cantidad actualizada correctamente'
                ]);
            }
        }
        
        return redirect()->route('tienda.carrito');
    }

    public function clear()
    {
        session()->forget('carrito');
        return redirect()->route('tienda.carrito')->with('success', 'Carrito vaciado');
    }
}

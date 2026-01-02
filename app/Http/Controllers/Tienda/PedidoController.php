<?php

namespace App\Http\Controllers\Tienda;

use App\Http\Controllers\Controller;
use App\Models\Tienda\Pedido;
use App\Models\Tienda\Producto;
use Illuminate\Support\Facades\Auth;

class PedidoController extends Controller
{
    public function store()
    {
        $carrito = session()->get('carrito');

        if (!$carrito) {
            return redirect()->route('tienda.productos');
        }

        $total = 0;
        foreach ($carrito as $item) {
            $total += $item['precio'] * $item['cantidad'];
        }

        $pedido = Pedido::create([
            'user_id' => Auth::id(),
            'total' => $total,
            'estado' => 'pendiente'
        ]);

        foreach ($carrito as $id => $item) {
            $pedido->productos()->attach($id, [
                'cantidad' => $item['cantidad'],
                'precio_unitario' => $item['precio']
            ]);
        }

        session()->forget('carrito');

        return redirect()->route('tienda.pedidos');
    }

    public function index()
    {
        $pedidos = Pedido::where('user_id', Auth::id())->get();
        return view('tienda.pedidos.index', compact('pedidos'));
    }
}

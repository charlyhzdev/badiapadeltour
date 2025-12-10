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

    /**
     * Listado de Complejos
     * Muestra todos los complejos activos.
     */
    public function complejos()
    {
        $complejos = Complejo::where('activo', true)->with('pistas')->get();
        return view('complejos.index', compact('complejos'));
    }

    /**
     * Detalle de una Pista
     * Muestra información detallada de una pista específica.
     */
    public function pistaDetalle($id)
    {
        $pista = Pista::with('complejo')->findOrFail($id);
        return view('pistas.detalle', compact('pista'));
    }

    /**
     * Formulario de Reserva
     * Muestra el formulario para hacer una reserva de una pista.
     */
    public function reservarFormulario($pistaId)
    {
        $pista = Pista::with('complejo')->findOrFail($pistaId);
        return view('reservas.crear', compact('pista'));
    }

    /**
     * Guardar Reserva (POST)
     * Procesa la creación de una reserva.
     */
    public function guardarReserva(Request $request, $pistaId)
    {
        $pista = Pista::findOrFail($pistaId);

        // Validar datos
        $validated = $request->validate([
            'fecha_reserva' => 'required|date|after_or_equal:today',
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin' => 'required|date_format:H:i|after:hora_inicio',
        ]);

        // Calcular precio total (diferencia de horas * precio_hora)
        $horaInicio = \Carbon\Carbon::createFromFormat('H:i', $validated['hora_inicio']);
        $horaFin = \Carbon\Carbon::createFromFormat('H:i', $validated['hora_fin']);
        $horas = $horaFin->diffInHours($horaInicio);
        $precioTotal = $horas * $pista->precio_hora;

        // Crear la reserva asociada al usuario actual
        \App\Models\Reserva::create([
            'user_id' => auth()->id(),
            'pista_id' => $pistaId,
            'fecha_reserva' => $validated['fecha_reserva'],
            'hora_inicio' => $validated['hora_inicio'],
            'hora_fin' => $validated['hora_fin'],
            'precio_total' => $precioTotal,
            'estado' => 'pendiente',
        ]);

        return redirect()->route('reservas.mis-reservas')->with('success', 'Reserva creada con éxito.');
    }

    /**
     * Mis Reservas (usuario autenticado)
     * Muestra las reservas del usuario autenticado.
     */
    public function misReservas()
    {
        $reservas = auth()->user()->reservas()->with('pista.complejo')->get();
        return view('reservas.mis-reservas', compact('reservas'));
    }
}
<?php

namespace App\Http\Controllers\Bpt;

use App\Http\Controllers\Controller;
use App\Models\Reserva;
use App\Models\Pista;
use App\Models\Complejo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservaController extends Controller
{
    public function formulario($pistaId)
    {
        $pista = Pista::with('complejo')->findOrFail($pistaId);
        
        // Obtener horario de disponibilidad del complejo
        $complejo = $pista->complejo;
        $horariosDisponibles = [];
        
        if ($complejo->hora_apertura && $complejo->hora_cierre) {
            $horaInicio = intval(substr($complejo->hora_apertura, 0, 2));
            $horaFin = intval(substr($complejo->hora_cierre, 0, 2));
            
            for ($hora = $horaInicio; $hora < $horaFin; $hora++) {
                $horariosDisponibles[] = str_pad($hora, 2, '0', STR_PAD_LEFT) . ':00';
            }
        } else {
            // Horarios por defecto si no están configurados (8 AM a 10 PM)
            for ($hora = 8; $hora < 22; $hora++) {
                $horariosDisponibles[] = str_pad($hora, 2, '0', STR_PAD_LEFT) . ':00';
            }
        }
        
        // Obtener próximos 30 días
        $diasDisponibles = [];
        for ($i = 0; $i < 30; $i++) {
            $fecha = now()->addDays($i)->format('Y-m-d');
            $diasDisponibles[] = $fecha;
        }
        
        return view('reservas.formulario', compact('pista', 'horariosDisponibles', 'diasDisponibles'));
    }

    public function guardar(Request $request, $pistaId)
    {
        $pista = Pista::findOrFail($pistaId);
        
        // Validar campos
        $validated = $request->validate([
            'fecha' => 'required|date|after_or_equal:today',
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin' => 'required|date_format:H:i',
        ], [
            'fecha.required' => 'La fecha es requerida.',
            'fecha.date' => 'La fecha debe ser válida.',
            'fecha.after_or_equal' => 'La fecha debe ser hoy o una fecha futura.',
            'hora_inicio.required' => 'La hora de inicio es requerida.',
            'hora_inicio.date_format' => 'La hora de inicio debe estar en formato HH:mm.',
            'hora_fin.required' => 'La hora de fin es requerida.',
            'hora_fin.date_format' => 'La hora de fin debe estar en formato HH:mm.',
        ]);

        // Validar que la hora de fin sea después de la hora de inicio
        $horaInicioMinutos = intval(substr($validated['hora_inicio'], 0, 2)) * 60 + intval(substr($validated['hora_inicio'], 3, 2));
        $horaFinMinutos = intval(substr($validated['hora_fin'], 0, 2)) * 60 + intval(substr($validated['hora_fin'], 3, 2));
        
        if ($horaFinMinutos <= $horaInicioMinutos) {
            return back()->withErrors([
                'hora_fin' => 'La hora de fin debe ser posterior a la hora de inicio.'
            ])->withInput();
        }

        // Verificar disponibilidad: buscar conflictos con reservas existentes
        $reservasExistentes = Reserva::where('pista_id', $pistaId)
            ->where('fecha_reserva', $validated['fecha'])
            ->where('estado', '!=', 'cancelada')
            ->get();

        foreach ($reservasExistentes as $reserva) {
            $reservaInicioMinutos = intval(substr($reserva->hora_inicio, 0, 2)) * 60 + intval(substr($reserva->hora_inicio, 3, 2));
            $reservaFinMinutos = intval(substr($reserva->hora_fin, 0, 2)) * 60 + intval(substr($reserva->hora_fin, 3, 2));
            
            // Verificar solapamiento: si hay solapamiento, rechazar
            if ($horaInicioMinutos < $reservaFinMinutos && $horaFinMinutos > $reservaInicioMinutos) {
                return back()->withErrors([
                    'horario' => 'El horario seleccionado no está disponible. Por favor, elige otro horario.'
                ])->withInput();
            }
        }

        // Calcular precio total basado en las horas
        $horas = ($horaFinMinutos - $horaInicioMinutos) / 60;
        $precioTotal = $horas * $pista->precio_hora;

        $reserva = Reserva::create([
            'user_id' => Auth::id(),
            'pista_id' => $pistaId,
            'fecha_reserva' => $validated['fecha'],
            'hora_inicio' => $validated['hora_inicio'],
            'hora_fin' => $validated['hora_fin'],
            'precio_total' => $precioTotal,
            'estado' => 'confirmada',
        ]);

        return redirect()->route('reservas.confirmacion', $reserva->id)->with('success', 'Reserva creada exitosamente');
    }

    public function confirmacion($id)
    {
        $reserva = Reserva::with(['pista.complejo', 'user'])->findOrFail($id);
        
        // Verificar que la reserva pertenece al usuario autenticado
        if ($reserva->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para ver esta reserva');
        }
        
        return view('reservas.confirmacion', compact('reserva'));
    }

    public function misReservas()
    {
        $reservas = Reserva::with(['pista.complejo'])
            ->where('user_id', Auth::id())
            ->orderBy('fecha_reserva', 'desc')
            ->orderBy('hora_inicio', 'desc')
            ->get();
            
        return view('reservas.mis-reservas', compact('reservas'));
    }

    public function editar($id)
    {
        $reserva = Reserva::with(['pista.complejo'])->findOrFail($id);
        
        // Verificar que la reserva pertenece al usuario autenticado
        if ($reserva->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para editar esta reserva');
        }
        
        // Verificar que la reserva es futura
        if ($reserva->fecha_reserva < now()->format('Y-m-d')) {
            return redirect()->route('reservas.mis-reservas')
                ->with('error', 'No puedes editar una reserva pasada');
        }
        
        // Obtener horarios disponibles del complejo
        $complejo = $reserva->pista->complejo;
        $horariosDisponibles = [];
        
        if ($complejo->hora_apertura && $complejo->hora_cierre) {
            $horaInicio = intval(substr($complejo->hora_apertura, 0, 2));
            $horaFin = intval(substr($complejo->hora_cierre, 0, 2));
            
            for ($hora = $horaInicio; $hora < $horaFin; $hora++) {
                $horariosDisponibles[] = str_pad($hora, 2, '0', STR_PAD_LEFT) . ':00';
            }
        } else {
            // Horarios por defecto si no están configurados
            for ($hora = 8; $hora < 22; $hora++) {
                $horariosDisponibles[] = str_pad($hora, 2, '0', STR_PAD_LEFT) . ':00';
            }
        }
        
        return view('reservas.editar', compact('reserva', 'horariosDisponibles'));
    }

    public function actualizar(Request $request, $id)
    {
        $reserva = Reserva::findOrFail($id);
        
        // Verificar que la reserva pertenece al usuario autenticado
        if ($reserva->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para editar esta reserva');
        }
        
        // Verificar que la reserva es futura
        if ($reserva->fecha_reserva < now()->format('Y-m-d')) {
            return redirect()->route('reservas.mis-reservas')
                ->with('error', 'No puedes editar una reserva pasada');
        }
        
        // Validar campos
        $validated = $request->validate([
            'fecha' => 'required|date|after_or_equal:today',
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin' => 'required|date_format:H:i',
        ]);
        
        // Validar que la hora de fin sea después de la hora de inicio
        $horaInicioMinutos = intval(substr($validated['hora_inicio'], 0, 2)) * 60 + intval(substr($validated['hora_inicio'], 3, 2));
        $horaFinMinutos = intval(substr($validated['hora_fin'], 0, 2)) * 60 + intval(substr($validated['hora_fin'], 3, 2));
        
        if ($horaFinMinutos <= $horaInicioMinutos) {
            return back()->withErrors([
                'hora_fin' => 'La hora de fin debe ser posterior a la hora de inicio.'
            ])->withInput();
        }
        
        // Verificar disponibilidad (excluyendo la reserva actual)
        $reservasExistentes = Reserva::where('pista_id', $reserva->pista_id)
            ->where('fecha_reserva', $validated['fecha'])
            ->where('estado', '!=', 'cancelada')
            ->where('id', '!=', $id)
            ->get();
        
        foreach ($reservasExistentes as $reservaExistente) {
            $reservaInicioMinutos = intval(substr($reservaExistente->hora_inicio, 0, 2)) * 60 + intval(substr($reservaExistente->hora_inicio, 3, 2));
            $reservaFinMinutos = intval(substr($reservaExistente->hora_fin, 0, 2)) * 60 + intval(substr($reservaExistente->hora_fin, 3, 2));
            
            if ($horaInicioMinutos < $reservaFinMinutos && $horaFinMinutos > $reservaInicioMinutos) {
                return back()->withErrors([
                    'horario' => 'El horario seleccionado no está disponible. Por favor, elige otro horario.'
                ])->withInput();
            }
        }
        
        // Calcular nuevo precio total
        $pista = $reserva->pista;
        $horas = ($horaFinMinutos - $horaInicioMinutos) / 60;
        $precioTotal = $horas * $pista->precio_hora;
        
        // Actualizar reserva
        $reserva->update([
            'fecha_reserva' => $validated['fecha'],
            'hora_inicio' => $validated['hora_inicio'],
            'hora_fin' => $validated['hora_fin'],
            'precio_total' => $precioTotal,
        ]);
        
        return redirect()->route('reservas.mis-reservas')
            ->with('success', 'Reserva actualizada exitosamente');
    }

    public function cancelar($id)
    {
        $reserva = Reserva::findOrFail($id);
        
        // Verificar que la reserva pertenece al usuario autenticado
        if ($reserva->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para cancelar esta reserva');
        }
        
        // Verificar que la reserva es futura
        if ($reserva->fecha_reserva < now()->format('Y-m-d')) {
            return redirect()->route('reservas.mis-reservas')
                ->with('error', 'No puedes cancelar una reserva pasada');
        }
        
        // Cambiar estado a cancelada
        $reserva->update(['estado' => 'cancelada']);
        
        return redirect()->route('reservas.mis-reservas')
            ->with('success', 'Reserva cancelada exitosamente');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Espacio;
use App\Models\Reserva;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ClienteController extends Controller
{
    /**
     * Muestra el catálogo de espacios disponibles con filtros y el historial de reservas del cliente.
     *
     * @param  Request  $request  Parámetros opcionales de búsqueda (buscar, tipo)
     * @return View
     */
    public function index(Request $request): View
    {
        $query = Espacio::where('disponible', true);

        if ($request->filled('buscar')) {
            $termino = $request->input('buscar');
            $query->where(function ($q) use ($termino): void {
                $q->where('nombre', 'like', "%{$termino}%")
                    ->orWhere('ubicacion', 'like', "%{$termino}%")
                    ->orWhere('tipo', 'like', "%{$termino}%");
            });
        }

        if ($request->filled('tipo') && $request->input('tipo') !== 'Todos') {
            $query->where('tipo', $request->input('tipo'));
        }

        $espacios = $query->orderBy('precio_hora', 'asc')->get();

        $misReservas = Reserva::with('espacio')
            ->where('user_id', Auth::id())
            ->orderBy('fecha', 'desc')
            ->orderBy('hora_inicio', 'desc')
            ->get();

        return view('cliente.dashboard', compact('espacios', 'misReservas'));
    }

    /**
     * Valida la disponibilidad del espacio, calcula el costo total y registra una nueva reserva.
     *
     * @param  Request  $request  Datos del formulario de reserva
     * @return RedirectResponse
     */
    public function storeReserva(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'espacio_id' => ['required', 'exists:espacios,id'],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'hora_fin' => ['required', 'date_format:H:i', 'after:hora_inicio'],
        ], [
            'espacio_id.required' => 'Debe seleccionar un espacio de trabajo.',
            'espacio_id.exists' => 'El espacio seleccionado no es válido.',
            'fecha.required' => 'La fecha de reserva es obligatoria.',
            'fecha.after_or_equal' => 'La fecha no puede ser anterior a hoy.',
            'hora_inicio.required' => 'Indique la hora de inicio.',
            'hora_fin.required' => 'Indique la hora de finalización.',
            'hora_fin.after' => 'La hora de fin debe ser posterior a la hora de inicio.',
        ]);

        $espacio = Espacio::findOrFail($validated['espacio_id']);

        if (! $espacio->disponible) {
            return redirect()
                ->route('cliente.dashboard')
                ->with('error', "El espacio '{$espacio->nombre}' no se encuentra disponible actualmente.");
        }

        $inicio = Carbon::createFromFormat('H:i', $validated['hora_inicio']);
        $fin = Carbon::createFromFormat('H:i', $validated['hora_fin']);
        $duracionHoras = max(1, $inicio->diffInHours($fin));
        $total = round($duracionHoras * (float) $espacio->precio_hora, 2);

        Reserva::create([
            'user_id' => Auth::id(),
            'espacio_id' => $espacio->id,
            'fecha' => $validated['fecha'],
            'hora_inicio' => $validated['hora_inicio'],
            'hora_fin' => $validated['hora_fin'],
            'total' => $total,
            'estado' => 'Confirmada',
        ]);

        return redirect()
            ->route('cliente.dashboard')
            ->with('success', "¡Reserva confirmada con éxito para '{$espacio->nombre}'!");
    }

    /**
     * Cambia el estado de una reserva perteneciente al cliente autenticado a Cancelada.
     *
     * @param  int  $id  Identificador de la reserva
     * @return RedirectResponse
     */
    public function cancelReserva(int $id): RedirectResponse
    {
        $reserva = Reserva::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $reserva->update(['estado' => 'Cancelada']);

        return redirect()
            ->route('cliente.dashboard')
            ->with('info', 'La reserva ha sido cancelada correctamente.');
    }
}
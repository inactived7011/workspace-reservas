<?php

namespace App\Http\Controllers;

use App\Models\Espacio;
use App\Models\Reserva;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    /**
     * Muestra el panel principal de administración con el listado de espacios y métricas base.
     *
     * @return View
     */
    public function index(): View
    {
        $espacios = Espacio::withCount('reservas')->latest()->get();

        $totalEspacios = $espacios->count();
        $espaciosDisponibles = $espacios->where('disponible', true)->count();
        $espaciosInactivos = $totalEspacios - $espaciosDisponibles;

        return view('admin.dashboard', compact(
            'espacios',
            'totalEspacios',
            'espaciosDisponibles',
            'espaciosInactivos'
        ));
    }

    /**
     * Valida y registra un nuevo espacio de trabajo en la base de datos.
     *
     * @param  Request  $request  Datos del formulario de creación
     * @return RedirectResponse
     */
    public function storeEspacio(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'tipo' => ['required', 'in:Escritorio Compartido,Sala de Reuniones,Oficina Privada'],
            'ubicacion' => ['required', 'string', 'max:150'],
            'precio_hora' => ['required', 'numeric', 'min:1', 'max:5000'],
            'capacidad' => ['required', 'integer', 'min:1', 'max:100'],
            'descripcion' => ['nullable', 'string', 'max:500'],
        ], [
            'nombre.required' => 'El nombre del espacio es obligatorio.',
            'tipo.required' => 'Debes seleccionar un tipo de espacio válido.',
            'tipo.in' => 'El tipo de espacio seleccionado no es válido.',
            'ubicacion.required' => 'La ubicación del espacio es obligatoria.',
            'precio_hora.required' => 'El precio por hora es obligatorio.',
            'precio_hora.min' => 'El precio por hora debe ser mayor o igual a S/ 1.00.',
            'capacidad.required' => 'La capacidad es obligatoria.',
            'capacidad.min' => 'La capacidad mínima es de 1 persona.',
        ]);

        $validated['disponible'] = true;

        $espacio = Espacio::create($validated);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', "Espacio '{$espacio->nombre}' registrado correctamente.");
    }

    /**
     * Valida y actualiza los datos de un espacio de trabajo existente.
     *
     * @param  Request  $request  Datos modificados del espacio
     * @param  Espacio  $espacio  Instancia del espacio a editar
     * @return RedirectResponse
     */
    public function updateEspacio(Request $request, Espacio $espacio): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'tipo' => ['required', 'in:Escritorio Compartido,Sala de Reuniones,Oficina Privada'],
            'ubicacion' => ['required', 'string', 'max:150'],
            'precio_hora' => ['required', 'numeric', 'min:1', 'max:5000'],
            'capacidad' => ['required', 'integer', 'min:1', 'max:100'],
            'descripcion' => ['nullable', 'string', 'max:500'],
        ], [
            'nombre.required' => 'El nombre del espacio es obligatorio.',
            'ubicacion.required' => 'La ubicación del espacio es obligatoria.',
            'precio_hora.min' => 'El precio por hora debe ser mayor o igual a S/ 1.00.',
            'capacidad.min' => 'La capacidad mínima es de 1 persona.',
        ]);

        $espacio->update($validated);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', "Espacio '{$espacio->nombre}' actualizado correctamente.");
    }

    /**
     * Alterna el estado de disponibilidad (activo/inactivo) de un espacio.
     *
     * @param  Espacio  $espacio  Instancia del espacio a modificar
     * @return RedirectResponse
     */
    public function toggleEspacio(Espacio $espacio): RedirectResponse
    {
        $espacio->disponible = ! $espacio->disponible;
        $espacio->save();

        $estadoTexto = $espacio->disponible ? 'activado' : 'desactivado';

        return redirect()
            ->route('admin.dashboard')
            ->with('success', "El espacio '{$espacio->nombre}' fue {$estadoTexto} correctamente.");
    }

    /**
     * Elimina un espacio solo si no posee reservas registradas en el sistema.
     *
     * @param  Espacio  $espacio  Instancia del espacio a eliminar
     * @return RedirectResponse
     */
    public function destroyEspacio(Espacio $espacio): RedirectResponse
    {
        if ($espacio->reservas()->exists()) {
            return redirect()
                ->route('admin.dashboard')
                ->with('error', "No se puede eliminar '{$espacio->nombre}' porque tiene reservas asociadas. Desactívalo en su lugar.");
        }

        $nombre = $espacio->nombre;
        $espacio->delete();

        return redirect()
            ->route('admin.dashboard')
            ->with('success', "Espacio '{$nombre}' eliminado permanentemente.");
    }

    /**
     * Muestra el listado global de reservas, filtros por estado/fecha y reporte financiero.
     *
     * @param  Request  $request  Parámetros opcionales de filtrado (estado, fecha_inicio, fecha_fin)
     * @return View
     */
    public function reservas(Request $request): View
    {
        $reservas = $this->buildReservasQuery($request)->get();

        $totalReservas = $reservas->count();
        $reservasConfirmadas = $reservas->where('estado', 'Confirmada')->count();
        $reservasCanceladas = $reservas->where('estado', 'Cancelada')->count();
        $ingresosConfirmados = (float) $reservas->where('estado', 'Confirmada')->sum('total');

        $resumenPorEspacio = $reservas
            ->where('estado', 'Confirmada')
            ->groupBy('espacio_id')
            ->map(function ($grupo) {
                $espacio = $grupo->first()->espacio;

                return [
                    'nombre' => $espacio?->nombre ?? 'Espacio eliminado',
                    'tipo' => $espacio?->tipo ?? '-',
                    'cantidad' => $grupo->count(),
                    'ingresos' => (float) $grupo->sum('total'),
                ];
            })
            ->sortByDesc('ingresos')
            ->values();

        return view('admin.reservas', compact(
            'reservas',
            'totalReservas',
            'reservasConfirmadas',
            'reservasCanceladas',
            'ingresosConfirmados',
            'resumenPorEspacio'
        ));
    }

    /**
     * Actualiza el estado de una reserva (Confirmada o Cancelada).
     *
     * @param  Request  $request  Nuevo estado validado
     * @param  Reserva  $reserva  Instancia de la reserva a actualizar
     * @return RedirectResponse
     */
    public function updateEstadoReserva(Request $request, Reserva $reserva): RedirectResponse
    {
        $validated = $request->validate([
            'estado' => ['required', 'in:Confirmada,Cancelada'],
        ], [
            'estado.required' => 'El estado es obligatorio.',
            'estado.in' => 'El estado debe ser Confirmada o Cancelada.',
        ]);

        $reserva->estado = $validated['estado'];
        $reserva->save();

        return redirect()
            ->route('admin.reservas.index', $request->only(['estado_filtro', 'fecha_inicio', 'fecha_fin']))
            ->with('success', "Reserva #{$reserva->id} actualizada a '{$reserva->estado}'.");
    }

    /**
     * Exporta en formato CSV compatible con Excel (UTF-8 BOM) las reservas filtradas y el total de ingresos.
     *
     * @param  Request  $request  Parámetros activos de filtrado
     * @return StreamedResponse
     */
    public function exportarReporteCsv(Request $request): StreamedResponse
    {
        $reservas = $this->buildReservasQuery($request)->get();
        $nombreArchivo = 'reporte_reservas_' . now()->format('Y-m-d_His') . '.csv';

        return response()->streamDownload(function () use ($reservas): void {
            $handle = fopen('php://output', 'w');

            // BOM UTF-8 para lectura correcta de tildes en Microsoft Excel
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'ID',
                'Cliente',
                'Correo',
                'Espacio',
                'Tipo',
                'Fecha',
                'Hora Inicio',
                'Hora Fin',
                'Total (S/)',
                'Estado',
            ]);

            $ingresosConfirmados = 0.0;

            foreach ($reservas as $reserva) {
                $total = (float) $reserva->total;

                if ($reserva->estado === 'Confirmada') {
                    $ingresosConfirmados += $total;
                }

                fputcsv($handle, [
                    $reserva->id,
                    $reserva->user?->name ?? 'Usuario eliminado',
                    $reserva->user?->email ?? '-',
                    $reserva->espacio?->nombre ?? 'Espacio eliminado',
                    $reserva->espacio?->tipo ?? '-',
                    $reserva->fecha,
                    $reserva->hora_inicio,
                    $reserva->hora_fin,
                    number_format($total, 2, '.', ''),
                    $reserva->estado,
                ]);
            }

            fputcsv($handle, []);
            fputcsv($handle, [
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                'TOTAL INGRESOS CONFIRMADOS (S/)',
                number_format($ingresosConfirmados, 2, '.', ''),
                '',
            ]);

            fclose($handle);
        }, $nombreArchivo, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Construye la consulta filtrada de reservas con relaciones cargadas (eager loading).
     *
     * @param  Request  $request  Filtros enviados por query string
     * @return Builder
     */
    private function buildReservasQuery(Request $request): Builder
    {
        $query = Reserva::with(['user', 'espacio'])->latest('fecha')->latest('id');

        if ($request->filled('estado') && in_array($request->estado, ['Confirmada', 'Cancelada'], true)) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('fecha_inicio')) {
            $query->whereDate('fecha', '>=', $request->fecha_inicio);
        }

        if ($request->filled('fecha_fin')) {
            $query->whereDate('fecha', '<=', $request->fecha_fin);
        }

        return $query;
    }
}
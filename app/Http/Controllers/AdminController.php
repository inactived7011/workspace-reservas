<?php

namespace App\Http\Controllers;

use App\Models\Espacio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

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
}
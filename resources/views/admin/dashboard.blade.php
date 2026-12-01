<x-app-layout>
    <div class="py-10" x-data="{ openCreate: false }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Navegación interna del Panel Admin --}}
            <div class="flex flex-wrap gap-2 border-b border-slate-200 pb-3">
                <a href="{{ route('admin.dashboard') }}"
                   class="px-4 py-2 text-sm font-semibold rounded-lg bg-sky-600 text-white shadow-sm">
                    Gestión de Espacios
                </a>
                <a href="{{ route('admin.reservas.index') }}"
                   class="px-4 py-2 text-sm font-semibold rounded-lg bg-white text-slate-700 border border-slate-300 hover:bg-slate-50">
                    Reservas y Reportes
                </a>
            </div>

            {{-- Alertas de éxito, error de negocio y validación --}}
            @if (session('success'))
                <div class="p-4 rounded-lg bg-green-100 border border-green-300 text-green-800 font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 rounded-lg bg-red-100 border border-red-300 text-red-800 font-medium">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 rounded-lg bg-red-100 border border-red-300 text-red-800">
                    <p class="font-semibold mb-1">Corrige los siguientes errores de validación:</p>
                    <ul class="list-disc list-inside text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Encabezado y botón de creación --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-bold text-slate-800">Panel de Administración — Espacios</h2>
                    <p class="text-sm text-slate-500">Gestiona la disponibilidad, tarifas y catálogo de espacios de WorkSpace Hub.</p>
                </div>
                <button
                    type="button"
                    @click="openCreate = true"
                    class="inline-flex items-center justify-center px-4 py-2.5 bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold rounded-lg shadow transition">
                    + Nuevo Espacio
                </button>
            </div>

            {{-- Tarjetas KPI --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-5 border-l-4 border-sky-600">
                    <p class="text-xs font-semibold uppercase text-slate-500">Total de Espacios</p>
                    <p class="text-3xl font-bold text-slate-800 mt-1">{{ $totalEspacios }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-5 border-l-4 border-green-600">
                    <p class="text-xs font-semibold uppercase text-slate-500">Disponibles</p>
                    <p class="text-3xl font-bold text-green-700 mt-1">{{ $espaciosDisponibles }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-5 border-l-4 border-amber-500">
                    <p class="text-xs font-semibold uppercase text-slate-500">Inactivos / Mantenimiento</p>
                    <p class="text-3xl font-bold text-amber-600 mt-1">{{ $espaciosInactivos }}</p>
                </div>
            </div>

            {{-- Tabla CRUD de Espacios --}}
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <div class="p-6 border-b border-slate-200">
                    <h3 class="text-lg font-semibold text-slate-800">Catálogo de Espacios Registrados</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                            <tr>
                                <th class="px-6 py-3 text-left">Espacio</th>
                                <th class="px-6 py-3 text-left">Tipo</th>
                                <th class="px-6 py-3 text-left">Precio / Hr</th>
                                <th class="px-6 py-3 text-center">Capacidad</th>
                                <th class="px-6 py-3 text-center">Reservas</th>
                                <th class="px-6 py-3 text-center">Estado</th>
                                <th class="px-6 py-3 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse ($espacios as $espacio)
                                <tr x-data="{ openEdit: false }" class="hover:bg-slate-50">
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-slate-800">{{ $espacio->nombre }}</p>
                                        <p class="text-xs text-slate-500">{{ $espacio->ubicacion }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-slate-700">{{ $espacio->tipo }}</td>
                                    <td class="px-6 py-4 font-semibold text-green-700">S/ {{ number_format($espacio->precio_hora, 2) }}</td>
                                    <td class="px-6 py-4 text-center text-slate-700">{{ $espacio->capacidad }} pax</td>
                                    <td class="px-6 py-4 text-center text-slate-700">{{ $espacio->reservas_count }}</td>
                                    <td class="px-6 py-4 text-center">
                                        @if ($espacio->disponible)
                                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                Disponible
                                            </span>
                                        @else
                                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-slate-200 text-slate-700">
                                                Inactivo
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap space-x-1">
                                        <button
                                            type="button"
                                            @click="openEdit = true"
                                            class="px-2.5 py-1.5 text-xs font-semibold bg-sky-100 text-sky-800 hover:bg-sky-200 rounded">
                                            Editar
                                        </button>

                                        <form action="{{ route('admin.espacios.toggle', $espacio) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                type="submit"
                                                class="px-2.5 py-1.5 text-xs font-semibold bg-amber-100 text-amber-800 hover:bg-amber-200 rounded">
                                                {{ $espacio->disponible ? 'Desactivar' : 'Activar' }}
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.espacios.destroy', $espacio) }}" method="POST" class="inline"
                                              onsubmit="return confirm('¿Seguro que deseas eliminar este espacio?');">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="px-2.5 py-1.5 text-xs font-semibold bg-red-100 text-red-800 hover:bg-red-200 rounded">
                                                Eliminar
                                            </button>
                                        </form>

                                        {{-- Modal Editar Espacio --}}
                                        <div
                                            x-show="openEdit"
                                            style="display: none;"
                                            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 text-left whitespace-normal">
                                            <div @click.away="openEdit = false" class="bg-white rounded-xl shadow-xl w-full max-w-lg p-6">
                                                <h3 class="text-lg font-bold text-slate-800 mb-4">Editar: {{ $espacio->nombre }}</h3>
                                                <form action="{{ route('admin.espacios.update', $espacio) }}" method="POST" novalidate class="space-y-4">
                                                    @csrf
                                                    @method('PUT')

                                                    <div>
                                                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nombre</label>
                                                        <input type="text" name="nombre" value="{{ $espacio->nombre }}"
                                                               class="w-full rounded-lg border-slate-300 text-sm">
                                                    </div>

                                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                                        <div>
                                                            <label class="block text-xs font-semibold text-slate-700 mb-1">Tipo</label>
                                                            <select name="tipo" class="w-full rounded-lg border-slate-300 text-sm">
                                                                <option value="Escritorio Compartido" @selected($espacio->tipo === 'Escritorio Compartido')>Escritorio Compartido</option>
                                                                <option value="Sala de Reuniones" @selected($espacio->tipo === 'Sala de Reuniones')>Sala de Reuniones</option>
                                                                <option value="Oficina Privada" @selected($espacio->tipo === 'Oficina Privada')>Oficina Privada</option>
                                                            </select>
                                                        </div>
                                                        <div>
                                                            <label class="block text-xs font-semibold text-slate-700 mb-1">Ubicación</label>
                                                            <input type="text" name="ubicacion" value="{{ $espacio->ubicacion }}"
                                                                   class="w-full rounded-lg border-slate-300 text-sm">
                                                        </div>
                                                    </div>

                                                    <div class="grid grid-cols-2 gap-3">
                                                        <div>
                                                            <label class="block text-xs font-semibold text-slate-700 mb-1">Precio / Hora (S/)</label>
                                                            <input type="number" step="0.01" name="precio_hora" value="{{ $espacio->precio_hora }}"
                                                                   class="w-full rounded-lg border-slate-300 text-sm">
                                                        </div>
                                                        <div>
                                                            <label class="block text-xs font-semibold text-slate-700 mb-1">Capacidad (pax)</label>
                                                            <input type="number" name="capacidad" value="{{ $espacio->capacidad }}"
                                                                   class="w-full rounded-lg border-slate-300 text-sm">
                                                        </div>
                                                    </div>

                                                    <div>
                                                        <label class="block text-xs font-semibold text-slate-700 mb-1">Descripción</label>
                                                        <textarea name="descripcion" rows="2" class="w-full rounded-lg border-slate-300 text-sm">{{ $espacio->descripcion }}</textarea>
                                                    </div>

                                                    <div class="flex justify-end gap-2 pt-2">
                                                        <button type="button" @click="openEdit = false"
                                                                class="px-4 py-2 text-sm rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100">
                                                            Cancelar
                                                        </button>
                                                        <button type="submit"
                                                                class="px-4 py-2 text-sm font-semibold rounded-lg bg-sky-600 text-white hover:bg-sky-700">
                                                            Guardar Cambios
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-slate-500">
                                        No hay espacios registrados todavía.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Modal Crear Nuevo Espacio --}}
        <div
            x-show="openCreate"
            style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div @click.away="openCreate = false" class="bg-white rounded-xl shadow-xl w-full max-w-lg p-6">
                <h3 class="text-lg font-bold text-slate-800 mb-4">Registrar Nuevo Espacio</h3>
                <form action="{{ route('admin.espacios.store') }}" method="POST" novalidate class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nombre</label>
                        <input type="text" name="nombre" value="{{ old('nombre') }}" placeholder="Ej: Sala Ejecutiva B"
                               class="w-full rounded-lg border-slate-300 text-sm">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Tipo</label>
                            <select name="tipo" class="w-full rounded-lg border-slate-300 text-sm">
                                <option value="Escritorio Compartido">Escritorio Compartido</option>
                                <option value="Sala de Reuniones">Sala de Reuniones</option>
                                <option value="Oficina Privada">Oficina Privada</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Ubicación</label>
                            <input type="text" name="ubicacion" value="{{ old('ubicacion') }}" placeholder="Ej: Piso 2 - Ala Norte"
                                   class="w-full rounded-lg border-slate-300 text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Precio / Hora (S/)</label>
                            <input type="number" step="0.01" name="precio_hora" value="{{ old('precio_hora') }}" placeholder="25.00"
                                   class="w-full rounded-lg border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Capacidad (pax)</label>
                            <input type="number" name="capacidad" value="{{ old('capacidad') }}" placeholder="4"
                                   class="w-full rounded-lg border-slate-300 text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Descripción</label>
                        <textarea name="descripcion" rows="2" placeholder="Equipamiento incluido..."
                                  class="w-full rounded-lg border-slate-300 text-sm">{{ old('descripcion') }}</textarea>
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="openCreate = false"
                                class="px-4 py-2 text-sm rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100">
                            Cancelar
                        </button>
                        <button type="submit"
                                class="px-4 py-2 text-sm font-semibold rounded-lg bg-sky-600 text-white hover:bg-sky-700">
                            Registrar Espacio
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
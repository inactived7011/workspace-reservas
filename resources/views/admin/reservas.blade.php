<x-app-layout>
    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Navegación interna del Panel Admin --}}
            <div class="flex flex-wrap gap-2 border-b border-slate-200 pb-3 print:hidden">
                <a href="{{ route('admin.dashboard') }}"
                   class="px-4 py-2 text-sm font-semibold rounded-lg bg-white text-slate-700 border border-slate-300 hover:bg-slate-50">
                    Gestión de Espacios
                </a>
                <a href="{{ route('admin.reservas.index') }}"
                   class="px-4 py-2 text-sm font-semibold rounded-lg bg-sky-600 text-white shadow-sm">
                    Reservas y Reportes
                </a>
            </div>

            {{-- Alertas --}}
            @if (session('success'))
                <div class="p-4 rounded-lg bg-green-100 border border-green-300 text-green-800 font-medium print:hidden">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 rounded-lg bg-red-100 border border-red-300 text-red-800 print:hidden">
                    <ul class="list-disc list-inside text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Encabezado y botones de exportación --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-bold text-slate-800">Reservas Globales y Reporte de Ingresos</h2>
                    <p class="text-sm text-slate-500">Controla las reservas de clientes, ingresos acumulados y exporta reportes en CSV.</p>
                </div>
                <div class="flex flex-wrap gap-2 print:hidden">
                    <a href="{{ route('admin.reportes.exportar', request()->query()) }}"
                       class="inline-flex items-center justify-center px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg shadow transition">
                        Exportar CSV
                    </a>
                    <button
                        type="button"
                        onclick="window.print()"
                        class="inline-flex items-center justify-center px-4 py-2.5 bg-slate-700 hover:bg-slate-800 text-white text-sm font-semibold rounded-lg shadow transition">
                        Imprimir / PDF
                    </button>
                </div>
            </div>

            {{-- Tarjetas KPI Financieras y Operativas --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-5 border-l-4 border-sky-600">
                    <p class="text-xs font-semibold uppercase text-slate-500">Total Reservas</p>
                    <p class="text-3xl font-bold text-slate-800 mt-1">{{ $totalReservas }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-5 border-l-4 border-green-600">
                    <p class="text-xs font-semibold uppercase text-slate-500">Confirmadas</p>
                    <p class="text-3xl font-bold text-green-700 mt-1">{{ $reservasConfirmadas }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-5 border-l-4 border-red-500">
                    <p class="text-xs font-semibold uppercase text-slate-500">Canceladas</p>
                    <p class="text-3xl font-bold text-red-600 mt-1">{{ $reservasCanceladas }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-5 border-l-4 border-emerald-600">
                    <p class="text-xs font-semibold uppercase text-slate-500">Ingresos Confirmados</p>
                    <p class="text-3xl font-bold text-emerald-700 mt-1">S/ {{ number_format($ingresosConfirmados, 2) }}</p>
                </div>
            </div>

            {{-- Filtros de reporte --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6 print:hidden">
                <form action="{{ route('admin.reservas.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-4 items-end">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Estado</label>
                        <select name="estado" class="w-full rounded-lg border-slate-300 text-sm">
                            <option value="">Todos los estados</option>
                            <option value="Confirmada" @selected(request('estado') === 'Confirmada')>Confirmada</option>
                            <option value="Cancelada" @selected(request('estado') === 'Cancelada')>Cancelada</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Fecha desde</label>
                        <input type="date" name="fecha_inicio" value="{{ request('fecha_inicio') }}"
                               class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Fecha hasta</label>
                        <input type="date" name="fecha_fin" value="{{ request('fecha_fin') }}"
                               class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit"
                                class="flex-1 px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold rounded-lg transition">
                            Filtrar
                        </button>
                        <a href="{{ route('admin.reservas.index') }}"
                           class="px-4 py-2 border border-slate-300 text-slate-700 hover:bg-slate-100 text-sm font-semibold rounded-lg transition">
                            Limpiar
                        </a>
                    </div>
                </form>
            </div>

            {{-- Resumen de Ingresos por Espacio --}}
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <div class="p-6 border-b border-slate-200">
                    <h3 class="text-lg font-semibold text-slate-800">Resumen de Ingresos por Espacio (Confirmadas)</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                            <tr>
                                <th class="px-6 py-3 text-left">Espacio</th>
                                <th class="px-6 py-3 text-left">Tipo</th>
                                <th class="px-6 py-3 text-center">Reservas Confirmadas</th>
                                <th class="px-6 py-3 text-right">Ingresos Generados</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse ($resumenPorEspacio as $item)
                                <tr>
                                    <td class="px-6 py-3 font-semibold text-slate-800">{{ $item['nombre'] }}</td>
                                    <td class="px-6 py-3 text-slate-600">{{ $item['tipo'] }}</td>
                                    <td class="px-6 py-3 text-center text-slate-700">{{ $item['cantidad'] }}</td>
                                    <td class="px-6 py-3 text-right font-bold text-emerald-700">S/ {{ number_format($item['ingresos'], 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-6 text-center text-slate-500">
                                        No hay ingresos confirmados para los filtros seleccionados.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Tabla Global de Reservas --}}
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <div class="p-6 border-b border-slate-200">
                    <h3 class="text-lg font-semibold text-slate-800">Historial Global de Reservas</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                            <tr>
                                <th class="px-6 py-3 text-left">#</th>
                                <th class="px-6 py-3 text-left">Cliente</th>
                                <th class="px-6 py-3 text-left">Espacio</th>
                                <th class="px-6 py-3 text-center">Fecha</th>
                                <th class="px-6 py-3 text-center">Horario</th>
                                <th class="px-6 py-3 text-right">Total</th>
                                <th class="px-6 py-3 text-center">Estado</th>
                                <th class="px-6 py-3 text-right print:hidden">Acción</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse ($reservas as $reserva)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-4 font-mono text-xs text-slate-500">#{{ $reserva->id }}</td>
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-slate-800">{{ $reserva->user?->name ?? 'Usuario eliminado' }}</p>
                                        <p class="text-xs text-slate-500">{{ $reserva->user?->email ?? '-' }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-medium text-slate-800">{{ $reserva->espacio?->nombre ?? 'Espacio eliminado' }}</p>
                                        <p class="text-xs text-slate-500">{{ $reserva->espacio?->tipo ?? '-' }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-center text-slate-700">{{ $reserva->fecha }}</td>
                                    <td class="px-6 py-4 text-center text-slate-700">{{ $reserva->hora_inicio }} - {{ $reserva->hora_fin }}</td>
                                    <td class="px-6 py-4 text-right font-semibold text-slate-800">S/ {{ number_format((float) $reserva->total, 2) }}</td>
                                    <td class="px-6 py-4 text-center">
                                        @if ($reserva->estado === 'Confirmada')
                                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                Confirmada
                                            </span>
                                        @else
                                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                                Cancelada
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap print:hidden">
                                        @php
                                            $nuevoEstado = $reserva->estado === 'Confirmada' ? 'Cancelada' : 'Confirmada';
                                        @endphp
                                        <form action="{{ route('admin.reservas.estado', $reserva) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="estado" value="{{ $nuevoEstado }}">
                                            <button
                                                type="submit"
                                                class="px-3 py-1.5 text-xs font-semibold rounded {{ $nuevoEstado === 'Cancelada' ? 'bg-red-100 text-red-800 hover:bg-red-200' : 'bg-green-100 text-green-800 hover:bg-green-200' }}">
                                                {{ $nuevoEstado === 'Cancelada' ? 'Cancelar' : 'Reconfirmar' }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-8 text-center text-slate-500">
                                        No se encontraron reservas registradas con los criterios actuales.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
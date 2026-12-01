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
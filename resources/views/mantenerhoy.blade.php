<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mantix — Panel de Control (P-05)</title>
    <!-- Cargamos Tailwind desde CDN para los estilos y la fuente Inter -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        html { scroll-behavior: smooth; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
    <div class="min-h-screen flex">

        <!-- Menú lateral fijo para navegar por las secciones -->
        <aside class="w-64 bg-slate-900 text-slate-200 hidden md:flex flex-col fixed inset-y-0 left-0 shadow-xl">
            <div class="p-6 border-b border-slate-800">
                <div class="flex items-center gap-3">
                    <!-- Logo hecho en SVG -->
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white shadow-lg shadow-blue-900/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 4v5c0 5-3.5 9-7 10-3.5-1-7-5-7-10V7l7-4z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 12h2l1.5-3 2 6 1.5-3h2"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-white tracking-tight leading-tight">Mantix</h1>
                        <p class="text-xs text-slate-400">Control de Activos • P-05</p>
                    </div>
                </div>
            </div>

            <!-- Enlaces internos a cada bloque de la pantalla -->
            <nav class="flex-1 p-4 space-y-1.5 text-sm font-medium">
                <a href="#resumen" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg bg-blue-600/20 text-blue-300 border border-blue-500/30">
                    <span>📊</span> Resumen Ejecutivo
                </a>
                <a href="#alertas" class="flex items-center justify-between px-3.5 py-2.5 rounded-lg hover:bg-slate-800 hover:text-white transition">
                    <span class="flex items-center gap-3"><span>🚨</span> Alertas Activas</span>
                    <!-- Si hay equipos vencidos mostramos el globito rojo con la cantidad -->
                    @if($totalAlertas > 0)
                        <span class="bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">{{ $totalAlertas }}</span>
                    @endif
                </a>
                <a href="#equipos" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg hover:bg-slate-800 hover:text-white transition">
                    <span>⚙️</span> Estado de Equipos
                </a>
                <a href="#historial" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg hover:bg-slate-800 hover:text-white transition">
                    <span>🗂️</span> Historial
                </a>
                <a href="#registrar" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg hover:bg-slate-800 hover:text-white transition">
                    <span>➕</span> Registrar
                </a>
            </nav>

            <!-- Pie del menú con el estado de la conexión -->
            <div class="p-4 border-t border-slate-800 text-xs text-slate-400">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span>PostgreSQL 18 • Conectado</span>
                </div>
                <p class="mt-1 text-slate-500">Base: mantenerhoy</p>
            </div>
        </aside>

        <!-- Área principal donde va todo el contenido -->
        <main class="flex-1 md:ml-64 p-6 lg:p-8 space-y-8">

            <!-- Título de la página y botón rápido para bajar a los formularios -->
            <header id="resumen" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <div>
                    <h2 class="text-2xl font-bold text-slate-900">Panel de Mantenimiento y Alertas</h2>
                    <p class="text-sm text-slate-500 mt-0.5">Monitoreo en tiempo real mediante vistas SQL dinámicas (RN-01 a RN-05)</p>
                </div>
                <a href="#registrar" class="inline-flex items-center justify-center gap-2 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition">
                    <span>+ Nuevo Registro</span>
                </a>
            </header>

            <!-- Aviso verde cuando se guarda o elimina algo bien -->
            @if(session('ok'))
                <div class="flex items-center gap-3 bg-emerald-50 text-emerald-800 px-4 py-3 rounded-xl border border-emerald-200 shadow-sm text-sm font-medium">
                    <span>✅</span>
                    <span>{{ session('ok') }}</span>
                </div>
            @endif

            <!-- Lista de errores si falla alguna validación o si intentan borrar un registro base -->
            @if($errors->any())
                <div class="bg-red-50 text-red-800 px-4 py-3 rounded-xl border border-red-200 shadow-sm text-sm">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Tarjetas KPI con el resumen rápido -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Equipos Totales</p>
                        <p class="text-3xl font-bold text-slate-900 mt-1">{{ $totalEquipos }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-slate-100 flex items-center justify-center text-xl">⚙️</div>
                </div>

                <div class="bg-gradient-to-br from-red-50 to-white p-5 rounded-2xl border border-red-200 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-red-600">En Alerta (RN-04)</p>
                        <p class="text-3xl font-bold text-red-700 mt-1">{{ $totalAlertas }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-red-100 flex items-center justify-center text-xl">🚨</div>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Sin Intervalo (RN-05)</p>
                        <p class="text-3xl font-bold text-slate-900 mt-1">{{ $sinIntervalo }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center text-xl">⏸️</div>
                </div>
            </div>

            <!-- Tabla de solo equipos vencidos (viene de la vista v_alertas) -->
            <section id="alertas" class="bg-white rounded-2xl border border-red-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 bg-red-50/70 border-b border-red-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-red-800">Alertas Activas (v_alertas)</h3>
                        <p class="text-xs text-red-600">Equipos cuyo tiempo transcurrido supera estrictamente su intervalo</p>
                    </div>
                    <span class="text-xs font-semibold bg-red-100 text-red-700 px-2.5 py-1 rounded-full">Prioridad Alta</span>
                </div>
                <div class="overflow-x-auto">
                    @if($alertas->isEmpty())
                        <div class="p-6 text-center text-slate-500 text-sm">
                            🎉 No hay equipos vencidos en alerta en este momento.
                        </div>
                    @else
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="bg-slate-50/60 border-b border-slate-100 text-xs uppercase tracking-wider text-slate-500">
                                    <th class="px-6 py-3">Equipo</th>
                                    <th class="px-6 py-3">Intervalo</th>
                                    <th class="px-6 py-3">Último Mantenimiento</th>
                                    <th class="px-6 py-3">Días Desde</th>
                                    <th class="px-6 py-3">Brecha</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($alertas as $a)
                                    <tr class="hover:bg-red-50/40 transition">
                                        <td class="px-6 py-3.5 font-semibold text-slate-900">{{ $a->nombre }}</td>
                                        <td class="px-6 py-3.5 text-slate-600">{{ $a->intervalo_dias }} días</td>
                                        <!-- Formateamos la fecha a día/mes/año -->
                                        <td class="px-6 py-3.5 text-slate-600">{{ \Carbon\Carbon::parse($a->fecha_ultimo_mantenimiento)->format('d/m/Y') }}</td>
                                        <td class="px-6 py-3.5 font-medium text-slate-800">{{ $a->dias_desde }} días</td>
                                        <td class="px-6 py-3.5">
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">
                                                +{{ $a->brecha }} días
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </section>

            <!-- Tabla general con todos los equipos (viene de v_dias_desde) -->
            <section id="equipos" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">Estado General de Equipos (v_dias_desde)</h3>
                    <p class="text-xs text-slate-500">Los 3 equipos principales (#1, #2, #3) son permanentes; los nuevos que agregues se pueden eliminar</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-slate-50/60 border-b border-slate-100 text-xs uppercase tracking-wider text-slate-500">
                                <th class="px-6 py-3">ID</th>
                                <th class="px-6 py-3">Equipo</th>
                                <th class="px-6 py-3">Intervalo</th>
                                <th class="px-6 py-3">Último Mantenimiento</th>
                                <th class="px-6 py-3">Días Desde</th>
                                <th class="px-6 py-3">Estado</th>
                                <th class="px-6 py-3 text-right">Acción</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($equipos as $e)
                                <!-- Revisamos si el equipo ya se pasó de su límite -->
                                @php
                                    $enAlerta = $e->intervalo_dias !== null && $e->dias_desde !== null && $e->dias_desde > $e->intervalo_dias;
                                @endphp
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="px-6 py-3.5 text-slate-500">#{{ $e->id }}</td>
                                    <td class="px-6 py-3.5 font-semibold text-slate-900">{{ $e->nombre }}</td>
                                    <td class="px-6 py-3.5 text-slate-600">{{ $e->intervalo_dias ? $e->intervalo_dias . ' días' : '—' }}</td>
                                    <td class="px-6 py-3.5 text-slate-600">
                                        {{ $e->fecha_ultimo_mantenimiento ? \Carbon\Carbon::parse($e->fecha_ultimo_mantenimiento)->format('d/m/Y') : 'Sin registros' }}
                                    </td>
                                    <td class="px-6 py-3.5 font-medium text-slate-800">{{ $e->dias_desde !== null ? $e->dias_desde . ' días' : '—' }}</td>
                                    <td class="px-6 py-3.5">
                                        <!-- Etiqueta de color según el estado del equipo -->
                                        @if($e->intervalo_dias === null)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Sin alerta (NULL)</span>
                                        @elseif($enAlerta)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">En alerta</span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">Al día</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3.5 text-right">
                                        <!-- Solo mostramos el botón Eliminar para los equipos nuevos (ID mayor a 3) -->
                                        @if($e->id > 3)
                                            <form action="/equipos/{{ $e->id }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este equipo y todo su historial?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 bg-red-50 hover:bg-red-100 px-2.5 py-1 rounded-lg transition">
                                                    Eliminar
                                                </button>
                                            </form>
                                        @else
                                            <span class="inline-flex items-center gap-1 text-xs font-medium text-slate-400" title="Equipo permanente del Dataset Dorado">
                                                🔒 Base
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Tabla con los últimos 15 mantenimientos hechos -->
            <section id="historial" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">Historial Reciente de Mantenimientos</h3>
                    <p class="text-xs text-slate-500">Últimos 15 eventos registrados (los 3 iniciales están protegidos)</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-slate-50/60 border-b border-slate-100 text-xs uppercase tracking-wider text-slate-500">
                                <th class="px-6 py-3">ID</th>
                                <th class="px-6 py-3">Equipo</th>
                                <th class="px-6 py-3">Fecha</th>
                                <th class="px-6 py-3">Tipo</th>
                                <th class="px-6 py-3 text-right">Acción</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($historial as $h)
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="px-6 py-3 text-slate-500">#{{ $h->id }}</td>
                                    <td class="px-6 py-3 font-medium text-slate-900">{{ $h->equipo }}</td>
                                    <td class="px-6 py-3 text-slate-600">{{ \Carbon\Carbon::parse($h->fecha)->format('d/m/Y') }}</td>
                                    <td class="px-6 py-3">
                                        <!-- Cambiamos el color según si fue preventivo o correctivo -->
                                        @if($h->tipo === 'PREVENTIVO')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">PREVENTIVO</span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-purple-100 text-purple-700">CORRECTIVO</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3 text-right">
                                        <!-- Solo dejamos borrar registros agregados después de los 3 base -->
                                        @if($h->id > 3)
                                            <form action="/mantenimientos/{{ $h->id }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este registro de mantenimiento?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 bg-red-50 hover:bg-red-100 px-2.5 py-1 rounded-lg transition">
                                                    Eliminar
                                                </button>
                                            </form>
                                        @else
                                            <span class="inline-flex items-center gap-1 text-xs font-medium text-slate-400" title="Registro permanente del Dataset Dorado">
                                                🔒 Base
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-6 text-center text-slate-500">Aún no hay mantenimientos registrados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Los dos formularios de abajo para registrar equipos y mantenimientos -->
            <div id="registrar" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Formulario para crear un equipo nuevo -->
                <form action="/equipos" method="POST" class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                    @csrf
                    <div>
                        <h3 class="font-bold text-lg text-slate-900">Registrar Nuevo Equipo</h3>
                        <p class="text-xs text-slate-500">El intervalo es opcional (si se deja vacío aplica RN-05)</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nombre del Equipo</label>
                        <input type="text" name="nombre" required placeholder="Ej. Equipo D - Compresor" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Intervalo en días (opcional)</label>
                        <input type="number" name="intervalo_dias" min="1" max="365" placeholder="Ej: 30, 90, 180 (máx. 365)" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                    </div>
                    <button type="submit" class="w-full bg-slate-900 text-white text-sm font-semibold px-4 py-2.5 rounded-xl hover:bg-slate-800 transition shadow-sm">
                        Guardar Equipo
                    </button>
                </form>

                <!-- Formulario para registrar un mantenimiento a un equipo -->
                <form action="/mantenimientos" method="POST" class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                    @csrf
                    <div>
                        <h3 class="font-bold text-lg text-slate-900">Registrar Mantenimiento</h3>
                        <p class="text-xs text-slate-500">Al registrar un evento, las alertas se recalculan automáticamente</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Equipo</label>
                        <select name="equipo_id" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 bg-white">
                            @foreach($equipos as $e)
                                <option value="{{ $e->id }}">{{ $e->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Fecha</label>
                            <input type="date" name="fecha" required value="{{ date('Y-m-d') }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Tipo</label>
                            <select name="tipo" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 bg-white">
                                <option value="PREVENTIVO">PREVENTIVO</option>
                                <option value="CORRECTIVO">CORRECTIVO</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-blue-600 text-white text-sm font-semibold px-4 py-2.5 rounded-xl hover:bg-blue-700 transition shadow-sm">
                        Registrar Evento
                    </button>
                </form>
            </div>

        </main>
    </div>
</body>
</html>
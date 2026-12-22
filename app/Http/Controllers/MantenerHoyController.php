<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MantenerHoyController extends Controller
{
    // Muestra la vista principal con el resumen, las tablas y el historial
    public function index()
    {
        // Traemos los datos ya calculados por las vistas SQL en PostgreSQL
        $equipos = DB::table('v_dias_desde')->orderBy('id')->get();
        $alertas = DB::table('v_alertas')->orderBy('brecha', 'desc')->get();

        // Sacamos los últimos 15 mantenimientos junto con el nombre del equipo
        $historial = DB::table('mantenimiento as m')
            ->join('equipo as e', 'm.equipo_id', '=', 'e.id')
            ->select('m.id', 'e.nombre as equipo', 'm.fecha', 'm.tipo')
            ->orderBy('m.fecha', 'desc')
            ->orderBy('m.id', 'desc')
            ->limit(15)
            ->get();

        // Contadores para las tarjetas de arriba
        $totalEquipos = $equipos->count();
        $totalAlertas = $alertas->count();
        $sinIntervalo = $equipos->whereNull('intervalo_dias')->count();

        // Mandamos todas las variables a la vista
        return view('mantenerhoy', compact(
            'equipos',
            'alertas',
            'historial',
            'totalEquipos',
            'totalAlertas',
            'sinIntervalo'
        ));
    }

    // Guarda un nuevo equipo validando que el intervalo en días sea coherente (1 a 365 días)
    public function storeEquipo(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:120|unique:equipo,nombre',
            // Opcional, pero si lo llenan debe estar entre 1 día y 1 año (365 días)
            'intervalo_dias' => 'nullable|integer|min:1|max:365',
        ], [
            'nombre.required' => 'El nombre del equipo es obligatorio.',
            'nombre.unique' => 'Ya existe un equipo con ese nombre.',
            'intervalo_dias.integer' => 'El intervalo debe ser un número entero de días.',
            'intervalo_dias.min' => 'El intervalo mínimo es de 1 día.',
            'intervalo_dias.max' => 'El intervalo máximo permitido es de 365 días (1 año). Ingresa un valor coherente.',
        ]);

        try {
            DB::table('equipo')->insert([
                'nombre' => trim($datos['nombre']),
                'intervalo_dias' => $datos['intervalo_dias'] ?? null,
            ]);

            return redirect()->back()->with('success', 'Equipo registrado correctamente.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['intervalo_dias' => 'No se pudo guardar el equipo. Verifica que el nombre no esté repetido y el intervalo sea válido.']);
        }
    }

    // Elimina un equipo agregado, cuidando de no borrar los 3 principales
    public function destroyEquipo(int $id)
    {
        // Bloqueamos los IDs 1, 2 y 3 para no dañar el Dataset Dorado
        if ((int)$id <= 3) {
            return redirect('/')->withErrors([
                'protegido' => 'No se pueden eliminar los 3 equipos principales del Dataset Dorado.'
            ]);
        }

        // Al borrar el equipo se borran también sus mantenimientos por cascada
        DB::table('equipo')->where('id', $id)->delete();

        return redirect('/')->with('ok', 'Equipo adicional eliminado correctamente.');
    }

    // Guarda un nuevo mantenimiento validando fecha y tipo
    public function storeMantenimiento(Request $request)
    {
        $anioActual = date('Y');

        // Validamos antes de tocar la base de datos para mostrar un mensaje claro al usuario
        $datos = $request->validate([
            'equipo_id' => 'required|integer|exists:equipo,id',
            'fecha' => [
                'required',
                'date',
                'after_or_equal:' . $anioActual . '-01-01', // Bloquea años anteriores (ej. 2024, 2025)
                'before_or_equal:today',                     // Bloquea fechas futuras
            ],
            'tipo' => 'required|in:PREVENTIVO,CORRECTIVO',
        ], [
            'equipo_id.required' => 'Debes seleccionar un equipo.',
            'equipo_id.exists' => 'El equipo seleccionado no existe.',
            'fecha.required' => 'Debes ingresar una fecha.',
            'fecha.date' => 'Por favor, ingresa una fecha con formato válido.',
            'fecha.after_or_equal' => 'Esa fecha y año no son válidos. Solo se permiten fechas del año actual (' . $anioActual . ').',
            'fecha.before_or_equal' => 'Esa fecha no es válida. No puedes registrar un mantenimiento en el futuro.',
            'tipo.required' => 'Debes seleccionar el tipo de mantenimiento.',
            'tipo.in' => 'El tipo debe ser PREVENTIVO o CORRECTIVO.',
        ]);

        try {
            // Insertamos el registro incluyendo la columna tipo
            DB::table('mantenimiento')->insert([
                'equipo_id' => $datos['equipo_id'],
                'fecha' => $datos['fecha'],
                'tipo' => $datos['tipo'],
            ]);

            return redirect()->back()->with('success', 'Mantenimiento registrado correctamente.');
        } catch (\Illuminate\Database\QueryException $e) {
            // Por si PostgreSQL rechaza la fecha por algún candado (CHECK / Trigger) interno
            return redirect()->back()
                ->withInput()
                ->withErrors(['fecha' => 'Esa fecha y año no son válidos según las reglas de la base de datos.']);
        }
    }

    // Elimina un registro de mantenimiento, menos los 3 que vienen de base
    public function destroyMantenimiento(int $id)
    {
        // No dejamos borrar los registros 1, 2 y 3 del Dataset Dorado
        if ((int)$id <= 3) {
            return redirect('/')->withErrors([
                'protegido' => 'No se pueden eliminar los 3 registros base del Dataset Dorado.'
            ]);
        }

        DB::table('mantenimiento')->where('id', $id)->delete();

        return redirect('/')->with('ok', 'Registro de mantenimiento eliminado. Las alertas se recalcularon.');
    }
}

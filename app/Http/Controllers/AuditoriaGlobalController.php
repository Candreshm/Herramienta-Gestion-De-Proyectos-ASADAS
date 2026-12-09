<?php

namespace App\Http\Controllers;

use App\Models\AuditoriaProyecto;
use App\Models\Proyecto;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\Response;

class AuditoriaGlobalController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('fiscal');
    }

    /**
     * Obtener query base con filtros comunes
     */
    private function getFilteredQuery(Request $request)
    {
        $query = AuditoriaProyecto::query()
            ->with(['proyecto', 'realizadoPor']);

        if ($request->filled('proyecto_id')) {
            $query->where('proyecto_id', $request->input('proyecto_id'));
        }

        if ($request->filled('accion')) {
            $query->where('accion', $request->input('accion'));
        }

        if ($request->filled('realizado_por_id')) {
            $query->where('realizado_por_id', $request->input('realizado_por_id'));
        }

        if ($request->filled('entidad')) {
            $query->where('entidad', $request->input('entidad'));
        }

        if ($request->filled('critica')) {
            $query->where('es_critica', $request->boolean('critica'));
        }

        if ($request->filled('fecha_desde')) {
            $query->whereDate('created_at', '>=', $request->input('fecha_desde'));
        }

        if ($request->filled('fecha_hasta')) {
            $query->whereDate('created_at', '<=', $request->input('fecha_hasta'));
        }

        return $query;
    }

    /**
     * Mostrar auditoría global de todas las acciones
     */
    public function index(Request $request): View
    {
        $query = $this->getFilteredQuery($request);

        // Ordenamiento y paginación
        $auditorias = $query
            ->latest('created_at')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        // Datos para los desplegables de filtro
        $proyectos = Proyecto::orderBy('nombre')->get();
        $usuarios = User::where('activo', true)->orderBy('name')->get();
        $acciones = AuditoriaProyecto::select('accion')
            ->distinct()
            ->orderBy('accion')
            ->pluck('accion');
        $entidades = AuditoriaProyecto::select('entidad')
            ->distinct()
            ->orderBy('entidad')
            ->pluck('entidad');

        return view('auditoria.global', compact(
            'auditorias',
            'proyectos',
            'usuarios',
            'acciones',
            'entidades'
        ));
    }

    /**
     * Ver detalles completos de una acción auditada
     */
    public function show(AuditoriaProyecto $auditoria): View
    {
        $this->authorize('view', $auditoria);

        return view('auditoria.show', compact('auditoria'));
    }

    /**
     * Exportar auditoría global a CSV
     */
    public function exportCsv(Request $request): Response
    {
        $this->authorize('viewAny', AuditoriaProyecto::class);

        $auditorias = $this->getFilteredQuery($request)->get();

        $filename = 'auditoria_global_' . now()->format('Y-m-d_H-i-s') . '.csv';

        return response()->streamDownload(function () use ($auditorias) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM para UTF-8

            // Encabezados del CSV
            fputcsv($handle, [
                'ID',
                'Proyecto',
                'Acción',
                'Entidad',
                'Descripción',
                'Realizado por',
                'Fecha',
                'Crítica'
            ]);

            // Datos
            foreach ($auditorias as $auditoria) {
                fputcsv($handle, [
                    $auditoria->id,
                    $auditoria->proyecto?->nombre ?? 'N/A',
                    $auditoria->accion,
                    $auditoria->entidad,
                    $auditoria->descripcion,
                    $auditoria->realizadoPor?->name ?? 'N/A',
                    $auditoria->created_at->format('Y-m-d H:i:s'),
                    $auditoria->es_critica ? 'Sí' : 'No'
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=utf-8',
        ]);
    }

    /**
     * Exportar auditoría global a PDF (HTML descargable)
     */
    public function exportPdf(Request $request)
    {
        $this->authorize('viewAny', AuditoriaProyecto::class);

        $auditorias = $this->getFilteredQuery($request)
            ->latest('created_at')
            ->get();

        $html = view('auditoria.pdf', compact('auditorias'))->render();

        $filename = 'auditoria_global_' . now()->format('Y-m-d_H-i-s') . '.html';

        return response($html)
            ->header('Content-Type', 'text/html; charset=utf-8')
            ->header('Content-Disposition', "attachment; filename=$filename");
    }
}


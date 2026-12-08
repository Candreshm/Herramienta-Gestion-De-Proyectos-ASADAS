<?php

namespace App\Http\Controllers;

use App\Models\AuditoriaProyecto;
use App\Models\Proyecto;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditoriaProyectoController extends Controller
{
    public function index(
        Request $request,
        Proyecto $proyecto
    ): View {
        $query = AuditoriaProyecto::query()
            ->with('realizadoPor')
            ->where('proyecto_id', $proyecto->id);

        if ($request->filled('accion')) {
            $query->where(
                'accion',
                $request->input('accion')
            );
        }

        if ($request->filled('critica')) {
            $query->where(
                'es_critica',
                $request->boolean('critica')
            );
        }

        $auditorias = $query
            ->latest('created_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $acciones = AuditoriaProyecto::where(
            'proyecto_id',
            $proyecto->id
        )
            ->select('accion')
            ->distinct()
            ->orderBy('accion')
            ->pluck('accion');

        return view(
            'auditoria.index',
            compact(
                'proyecto',
                'auditorias',
                'acciones'
            )
        );
    }
}

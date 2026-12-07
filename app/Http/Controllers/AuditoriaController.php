<?php

namespace App\Http\Controllers;

use App\Models\Auditoria;
use App\Models\Proyecto;
use Illuminate\View\View;

class AuditoriaController extends Controller
{
    public function index(): View
    {
        $proyectos = Proyecto::with('estado')->orderBy('codigo')->get();

        return view('auditoria.index', compact('proyectos'));
    }

    public function historial(Proyecto $proyecto): View
    {
        $registros = Auditoria::with('usuario')
            ->where('proyecto_id', $proyecto->id)
            ->latest()
            ->get();

        return view('auditoria.historial', compact('proyecto', 'registros'));
    }

    public function detalle(Auditoria $auditoria): View
    {
        $auditoria->load(['usuario', 'proyecto']);

        return view('auditoria.detalle', compact('auditoria'));
    }
}
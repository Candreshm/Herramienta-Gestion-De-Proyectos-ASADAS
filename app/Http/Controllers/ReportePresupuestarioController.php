<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use Illuminate\View\View;

class ReportePresupuestarioController extends Controller
{
    public function index(): View
    {
        $proyectos = Proyecto::with([
            'validacionPresupuestaria',
            'avances' => function ($query) {
                $query->orderByDesc('fecha')
                    ->orderByDesc('id');
            },
        ])
            ->orderBy('nombre')
            ->get();

        return view('reportes.presupuestarios', compact('proyectos'));
    }
}

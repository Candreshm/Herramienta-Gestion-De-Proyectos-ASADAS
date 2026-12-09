<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProyectoRequest;
use App\Http\Requests\UpdateProyectoHu05Request;
use App\Http\Requests\UpdateProyectoRequest;
use App\Models\EstadoProyecto;
use App\Models\EvidenciaProyecto;
use App\Models\Proyecto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use App\Services\AuditoriaService;

class ProyectoController extends Controller
{
    public function index(Request $request): View
{
    $query = Proyecto::with(['estado', 'creador']);

    if ($request->filled('buscar')) {
        $buscar = trim($request->buscar);

        $query->where(function ($q) use ($buscar) {
            $q->where('codigo', 'like', "%{$buscar}%")
                ->orWhere('nombre', 'like', "%{$buscar}%");
        });
    }

    if ($request->filled('estado')) {
        $query->where(
            'estado_proyecto_id',
            $request->estado
        );
    }

    if ($request->filled('criticidad')) {
        $query->where(
            'criticidad',
            $request->criticidad
        );
    }

    if ($request->filled('prioridad')) {
        $query->where(
            'prioridad',
            $request->prioridad
        );
    }

    $proyectos = $query
        ->latest()
        ->paginate(10)
        ->withQueryString();

    $estados = EstadoProyecto::orderBy('nombre')->get();

    return view(
        'proyectos.index',
        compact('proyectos', 'estados')
    );
}
    public function create(): View
    {
        return view('proyectos.create');
    }

    public function store(
        StoreProyectoRequest $request
    ): RedirectResponse {
        $estadoRegistrado = EstadoProyecto::where(
            'nombre',
            'Registrado'
        )->firstOrFail();

        $proyecto = Proyecto::create([
            'codigo' => $request->codigo,
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'objetivo' => $request->objetivo,
            'estado_proyecto_id' => $estadoRegistrado->id,
            'creado_por_id' => $request->user()->id,
            'activo' => true,
        ]);

        return redirect()
            ->route('proyectos.show', $proyecto)
            ->with(
                'success',
                'La iniciativa se registró correctamente.'
            );
    }

    public function show(Proyecto $proyecto): View
    {
        $proyecto->load(['estado', 'creador']);

        return view(
            'proyectos.show',
            compact('proyecto')
        );
    }

    public function edit(
        Proyecto $proyecto
    ): View|RedirectResponse {
        $proyecto->load('estado');

        $estado = $proyecto->estado?->nombre;

        if (in_array(
            $estado,
            ['Aprobado', 'Finalizado'],
            true
        )) {
            return redirect()
                ->route('proyectos.show', $proyecto)
                ->with(
                    'error',
                    'No se puede editar un proyecto aprobado o finalizado.'
                );
        }

        return view(
            'proyectos.edit',
            compact('proyecto')
        );
    }

    public function update(
        UpdateProyectoRequest $request,
        Proyecto $proyecto
    ): RedirectResponse {
        $proyecto->load('estado');

        $estado = $proyecto->estado?->nombre;

        if (in_array(
            $estado,
            ['Aprobado', 'Finalizado'],
            true
        )) {
            return redirect()
                ->route('proyectos.show', $proyecto)
                ->with(
                    'error',
                    'No se puede modificar un proyecto aprobado o finalizado.'
                );
        }
        $datosAnteriores = $proyecto
    ->only([
        'codigo',
        'nombre',
        'descripcion',
        'objetivo',
    ]);

        $proyecto->update([
            'codigo' => $request->codigo,
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'objetivo' => $request->objetivo,
        ]);

        AuditoriaService::registrar(
    proyecto: $proyecto,
    accion: 'PROYECTO_MODIFICADO',
    descripcion:
        'Se modificó la información general del proyecto.',
    usuario: $request->user(),
    entidad: Proyecto::class,
    entidadId: $proyecto->id,
    datosAnteriores: $datosAnteriores,
    datosNuevos: $proyecto
        ->only([
            'codigo',
            'nombre',
            'descripcion',
            'objetivo',
        ])
);

        return redirect()
            ->route('proyectos.show', $proyecto)
            ->with(
                'success',
                'El proyecto se actualizó correctamente.'
            );
    }

    public function editHu05(
        Proyecto $proyecto
    ): View {
        return view(
            'proyectos.hu05',
            compact('proyecto')
        );
    }

    public function updateHu05(
        UpdateProyectoHu05Request $request,
        Proyecto $proyecto
    ): RedirectResponse {
        $datosAnteriores = $proyecto
    ->only([
        'justificacion',
        'costo_estimado',
        'impacto_esperado',
        'nivel_riesgo',
        'criticidad',
        'prioridad',
    ]);
        $proyecto->update([
            'justificacion' => $request->justificacion,
            'costo_estimado' => $request->costo_estimado,
            'impacto_esperado' => $request->impacto_esperado,
            'nivel_riesgo' => $request->nivel_riesgo,
            'criticidad' => $request->criticidad,
            'prioridad' => $request->prioridad,
        ]);

        if ($request->hasFile('evidencia')) {
            $archivo = $request->file('evidencia');

            $ruta = $archivo->store(
                'evidencias/proyectos',
                'public'
            );

            EvidenciaProyecto::create([
                'proyecto_id' => $proyecto->id,
                'nombre_original' =>
                    $archivo->getClientOriginalName(),
                'ruta' => $ruta,
                'tipo_mime' => $archivo->getMimeType(),
                'tamano' => $archivo->getSize(),
                'hash' => hash_file(
                    'sha256',
                    $archivo->getRealPath()
                ),
            ]);
        }

        AuditoriaService::registrar(
    proyecto: $proyecto,
    accion: 'INFORMACION_COMPLEMENTARIA_MODIFICADA',
    descripcion:
        'Se modificó la información complementaria del proyecto.',
    usuario: $request->user(),
    entidad: Proyecto::class,
    entidadId: $proyecto->id,
    datosAnteriores: $datosAnteriores,
    datosNuevos: $proyecto
        ->only([
            'justificacion',
            'costo_estimado',
            'impacto_esperado',
            'nivel_riesgo',
            'criticidad',
            'prioridad',
        ])
);

        return redirect()
            ->route('proyectos.show', $proyecto)
            ->with(
                'success',
                'La información de HU-05 se guardó correctamente.'
            );
    }
}

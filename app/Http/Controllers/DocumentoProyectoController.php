<?php

namespace App\Http\Controllers;

use App\Models\DocumentoProyecto;
use App\Models\Proyecto;
use App\Models\TipoDocumento;
use App\Services\AuditoriaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentoProyectoController extends Controller
{
    public function index(
        Request $request,
        Proyecto $proyecto
    ): View {
        $query = $proyecto->documentos()
            ->with(['tipo', 'subidoPor'])
            ->where('activo', true);

        /*
        |--------------------------------------------------------------------------
        | HU-19: búsqueda libre
        |--------------------------------------------------------------------------
        */

        if ($request->filled('buscar')) {
            $buscar = trim($request->input('buscar'));

            $query->where(function ($q) use ($buscar) {
                $q->where(
                    'nombre_original',
                    'like',
                    '%' . $buscar . '%'
                )
                ->orWhere(
                    'descripcion',
                    'like',
                    '%' . $buscar . '%'
                )
                ->orWhere(
                    'hash_archivo',
                    'like',
                    '%' . $buscar . '%'
                );
            });
        }

        /*
        |--------------------------------------------------------------------------
        | HU-19: filtro por tipo documental
        |--------------------------------------------------------------------------
        */

        if ($request->filled('tipo_documento_id')) {
            $query->where(
                'tipo_documento_id',
                $request->input('tipo_documento_id')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | HU-19: rango de fechas
        |--------------------------------------------------------------------------
        */

        if ($request->filled('fecha_desde')) {
            $query->whereDate(
                'fecha_documento',
                '>=',
                $request->input('fecha_desde')
            );
        }

        if ($request->filled('fecha_hasta')) {
            $query->whereDate(
                'fecha_documento',
                '<=',
                $request->input('fecha_hasta')
            );
        }

        $documentos = $query
            ->latest('fecha_documento')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $tipos = TipoDocumento::where(
            'activo',
            true
        )
            ->orderBy('nombre')
            ->get();

        $totalDocumentos = $proyecto->documentos()
            ->where('activo', true)
            ->count();

        return view(
            'documentos.index',
            compact(
                'proyecto',
                'documentos',
                'tipos',
                'totalDocumentos'
            )
        );
    }

    public function store(
        Request $request,
        Proyecto $proyecto
    ): RedirectResponse {
        $datos = $request->validate([
            'tipo_documento_id' => [
                'required',
                'exists:tipos_documento,id',
            ],

            'archivo' => [
                'required',
                'file',
                'max:10240',
                'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png',
            ],

            'descripcion' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'fecha_documento' => [
                'nullable',
                'date',
            ],
        ]);

        $archivo = $request->file('archivo');

        $extension = strtolower(
            $archivo->getClientOriginalExtension()
        );

        $nombreAlmacenado =
            Str::uuid()->toString()
            . '.'
            . $extension;

        $directorio =
            'proyectos/'
            . $proyecto->id
            . '/expediente';

        $ruta = $archivo->storeAs(
            $directorio,
            $nombreAlmacenado,
            'local'
        );

        $rutaCompleta = Storage::disk('local')
            ->path($ruta);

        $hash = hash_file(
            'sha256',
            $rutaCompleta
        );

        $documento = DocumentoProyecto::create([
            'proyecto_id' =>
                $proyecto->id,

            'tipo_documento_id' =>
                $datos['tipo_documento_id'],

            'nombre_original' =>
                $archivo->getClientOriginalName(),

            'nombre_almacenado' =>
                $nombreAlmacenado,

            'ruta_archivo' =>
                $ruta,

            'mime_type' =>
                $archivo->getMimeType(),

            'tamano_bytes' =>
                $archivo->getSize(),

            'hash_archivo' =>
                $hash,

            'descripcion' =>
                $datos['descripcion'] ?? null,

            'fecha_documento' =>
                $datos['fecha_documento'] ?? null,

            'subido_por_id' =>
                $request->user()->id,

            'activo' => true,
        ]);

        /*
        |--------------------------------------------------------------------------
        | HU-22 / HU-23: trazabilidad del documento agregado
        |--------------------------------------------------------------------------
        */

        AuditoriaService::registrar(
            proyecto: $proyecto,
            accion: 'DOCUMENTO_AGREGADO',
            descripcion:
                'Se agregó un documento al expediente del proyecto.',
            usuario: $request->user(),
            entidad: DocumentoProyecto::class,
            entidadId: $documento->id,
            datosNuevos: [
                'nombre_original' =>
                    $documento->nombre_original,

                'tipo_documento_id' =>
                    $documento->tipo_documento_id,

                'fecha_documento' =>
                    $documento->fecha_documento
                        ?->format('Y-m-d'),

                'hash_archivo' =>
                    $documento->hash_archivo,
            ]
        );

        return back()->with(
            'success',
            'El documento se agregó al expediente correctamente.'
        );
    }

    public function download(
        Proyecto $proyecto,
        DocumentoProyecto $documento
    ): StreamedResponse {
        abort_unless(
            (int) $documento->proyecto_id
                === (int) $proyecto->id,
            404
        );

        abort_unless(
            $documento->activo,
            404
        );

        abort_unless(
            Storage::disk('local')
                ->exists($documento->ruta_archivo),
            404
        );

        return Storage::disk('local')->download(
            $documento->ruta_archivo,
            $documento->nombre_original
        );
    }

    public function destroy(
        Proyecto $proyecto,
        DocumentoProyecto $documento
    ): RedirectResponse {
        abort_unless(
            (int) $documento->proyecto_id
                === (int) $proyecto->id,
            404
        );

        /*
        |--------------------------------------------------------------------------
        | Conservar estado previo para auditoría
        |--------------------------------------------------------------------------
        */

        $anterior = $documento->toArray();

        /*
        |--------------------------------------------------------------------------
        | Retiro lógico del expediente
        |--------------------------------------------------------------------------
        */

        $documento->update([
            'activo' => false,
        ]);

        /*
        |--------------------------------------------------------------------------
        | HU-24: acción crítica
        |--------------------------------------------------------------------------
        */

        AuditoriaService::registrar(
            proyecto: $proyecto,
            accion: 'DOCUMENTO_RETIRADO',
            descripcion:
                'Se retiró un documento del expediente del proyecto.',
            usuario: request()->user(),
            entidad: DocumentoProyecto::class,
            entidadId: $documento->id,
            datosAnteriores: $anterior,
            datosNuevos: $documento
                ->fresh()
                ->toArray(),
            esCritica: true
        );

        return back()->with(
            'success',
            'El documento se retiró del expediente.'
        );
    }
}
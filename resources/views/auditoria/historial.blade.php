@extends('layouts.app')

@section('title', 'Historial del proyecto')

@section('content')

<div class="page-header">
    <div>
        <h2 class="page-title">Historial: {{ $proyecto->codigo }} - {{ $proyecto->nombre }}</h2>
        <p class="page-subtitle">Cambios y aprobaciones registrados, del más reciente al más antiguo.</p>
    </div>
    <a href="{{ route('auditoria.index') }}" class="btn btn-primary">Volver a proyectos</a>
</div>

<div class="card">
    @if($registros->isEmpty())
        <p>No hay información disponible: este proyecto no tiene cambios registrados.</p>
    @else
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr>
                    <th style="text-align:left; padding:8px; border-bottom:1px solid #ddd;">Fecha y hora</th>
                    <th style="text-align:left; padding:8px; border-bottom:1px solid #ddd;">Usuario</th>
                    <th style="text-align:left; padding:8px; border-bottom:1px solid #ddd;">Acción</th>
                    <th style="text-align:left; padding:8px; border-bottom:1px solid #ddd;">Cambio</th>
                    <th style="text-align:left; padding:8px; border-bottom:1px solid #ddd;">Detalle</th>
                </tr>
            </thead>
            <tbody>
                @foreach($registros as $r)
                    <tr>
                        <td style="padding:8px; border-bottom:1px solid #eee;">{{ $r->created_at->format('d/m/Y H:i:s') }}</td>
                        <td style="padding:8px; border-bottom:1px solid #eee;">{{ $r->usuario->name ?? 'Usuario eliminado' }}</td>
                        <td style="padding:8px; border-bottom:1px solid #eee;">
                            {{ ucfirst(str_replace('_', ' ', $r->accion)) }}
                            @if($r->critica)
                                <strong style="color:#dc3545;">(crítica)</strong>
                            @endif
                        </td>
                        <td style="padding:8px; border-bottom:1px solid #eee;">
                            {{ \Illuminate\Support\Str::limit(($r->valor_anterior ?? '—') . ' → ' . ($r->valor_nuevo ?? '—'), 120) }}
                        </td>
                        <td style="padding:8px; border-bottom:1px solid #eee;">
                            <a href="{{ route('auditoria.detalle', $r->id) }}" class="btn btn-primary">Ver detalle</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

@endsection
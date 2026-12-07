@extends('layouts.app')

@section('title', 'Auditoría')

@section('content')

<div class="page-header">
    <div>
        <h2 class="page-title">Historial de cambios y aprobaciones</h2>
        <p class="page-subtitle">Seleccione un proyecto para consultar su historial.</p>
    </div>
</div>

<div class="card">
    <table style="width:100%; border-collapse:collapse;">
        <thead>
            <tr>
                <th style="text-align:left; padding:8px; border-bottom:1px solid #ddd;">Código</th>
                <th style="text-align:left; padding:8px; border-bottom:1px solid #ddd;">Proyecto</th>
                <th style="text-align:left; padding:8px; border-bottom:1px solid #ddd;">Estado actual</th>
                <th style="text-align:left; padding:8px; border-bottom:1px solid #ddd;">Historial</th>
            </tr>
        </thead>
        <tbody>
            @forelse($proyectos as $p)
                <tr>
                    <td style="padding:8px; border-bottom:1px solid #eee;">{{ $p->codigo }}</td>
                    <td style="padding:8px; border-bottom:1px solid #eee;">{{ $p->nombre }}</td>
                    <td style="padding:8px; border-bottom:1px solid #eee;">{{ $p->estado->nombre ?? 'Sin estado' }}</td>
                    <td style="padding:8px; border-bottom:1px solid #eee;">
                        <a href="{{ route('auditoria.historial', $p->id) }}" class="btn btn-primary">Ver historial</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="padding:8px;">No hay proyectos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
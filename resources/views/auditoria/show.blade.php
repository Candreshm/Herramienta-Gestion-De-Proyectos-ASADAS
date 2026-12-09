@extends('layouts.app')

@section('title', 'Detalle de Acción Auditada')

@section('content')

<div class="page-header">
    <div>
        <h2 class="page-title">
            Detalle de Acción #{{ $auditoria->id }}
        </h2>

        <p class="page-subtitle">
            {{ $auditoria->proyecto?->codigo }} — {{ $auditoria->proyecto?->nombre ?? 'Sin proyecto' }}
        </p>
    </div>

    <a href="{{ route('auditoria.global.index') }}" class="btn btn-secondary">
        ← Volver
    </a>
</div>

<div class="card">

    <h3 class="section-title">Información General</h3>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">

        <div>
            <label class="form-label">Acción</label>
            <p style="font-size: 1.1rem; font-weight: 500;">
                <span class="badge" style="background-color: 
                    @if($auditoria->accion === 'Creado')
                        #28a745
                    @elseif($auditoria->accion === 'Actualizado')
                        #ffc107
                    @elseif($auditoria->accion === 'Eliminado')
                        #dc3545
                    @else
                        #6c757d
                    @endif
                ">
                    {{ $auditoria->accion }}
                </span>
            </p>
        </div>

        <div>
            <label class="form-label">Entidad</label>
            <p style="font-size: 1.1rem; font-weight: 500;">{{ $auditoria->entidad }}</p>
        </div>

        <div>
            <label class="form-label">Realizado por</label>
            <p style="font-size: 1.1rem; font-weight: 500;">{{ $auditoria->realizadoPor?->name ?? 'N/A' }}</p>
        </div>

        <div>
            <label class="form-label">Fecha y Hora</label>
            <p style="font-size: 1.1rem; font-weight: 500;">{{ $auditoria->created_at->format('d/m/Y H:i:s') }}</p>
        </div>

        <div>
            <label class="form-label">Proyecto</label>
            <p style="font-size: 1.1rem; font-weight: 500;">
                {{ $auditoria->proyecto?->codigo ?? 'N/A' }} - {{ $auditoria->proyecto?->nombre ?? 'Sin proyecto' }}
            </p>
        </div>

        <div>
            <label class="form-label">Estado</label>
            <p style="font-size: 1.1rem; font-weight: 500;">
                @if($auditoria->es_critica)
                    <span class="badge" style="background-color: #dc3545;">⚠️ Acción Crítica</span>
                @else
                    <span class="badge" style="background-color: #6c757d;">Normal</span>
                @endif
            </p>
        </div>

    </div>

</div>

<div class="card section-spacing">

    <h3 class="section-title">Descripción</h3>

    <div style="background-color: #f8f9fa; padding: 1.5rem; border-radius: 4px; border-left: 4px solid #007bff;">
        <p style="margin: 0; line-height: 1.6;">
            {{ $auditoria->descripcion ?: 'Sin descripción disponible' }}
        </p>
    </div>

</div>

@if($auditoria->datos_anteriores || $auditoria->datos_nuevos)

    <div class="card section-spacing">

        <h3 class="section-title">Cambios Realizados</h3>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">

            <!-- Valores Anteriores -->
            <div>
                <h4 style="color: #dc3545; margin-bottom: 1rem; font-weight: 600;">
                    📌 Valores Anteriores
                </h4>

                @if($auditoria->datos_anteriores && count($auditoria->datos_anteriores) > 0)
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background-color: #f8f9fa;">
                                <th style="padding: 0.75rem; text-align: left; border-bottom: 1px solid #dee2e6; font-weight: 600;">Campo</th>
                                <th style="padding: 0.75rem; text-align: left; border-bottom: 1px solid #dee2e6; font-weight: 600;">Valor</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($auditoria->datos_anteriores as $campo => $valor)
                                <tr style="border-bottom: 1px solid #dee2e6;">
                                    <td style="padding: 0.75rem;"><strong>{{ $campo }}</strong></td>
                                    <td style="padding: 0.75rem;">
                                        @if(is_array($valor))
                                            <code>{{ json_encode($valor) }}</code>
                                        @else
                                            {{ $valor ?? '(vacío)' }}
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p style="color: #999; font-style: italic;">No hay datos anteriores registrados</p>
                @endif
            </div>

            <!-- Valores Nuevos -->
            <div>
                <h4 style="color: #28a745; margin-bottom: 1rem; font-weight: 600;">
                    ✅ Valores Nuevos
                </h4>

                @if($auditoria->datos_nuevos && count($auditoria->datos_nuevos) > 0)
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background-color: #f8f9fa;">
                                <th style="padding: 0.75rem; text-align: left; border-bottom: 1px solid #dee2e6; font-weight: 600;">Campo</th>
                                <th style="padding: 0.75rem; text-align: left; border-bottom: 1px solid #dee2e6; font-weight: 600;">Valor</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($auditoria->datos_nuevos as $campo => $valor)
                                <tr style="border-bottom: 1px solid #dee2e6;">
                                    <td style="padding: 0.75rem;"><strong>{{ $campo }}</strong></td>
                                    <td style="padding: 0.75rem;">
                                        @if(is_array($valor))
                                            <code>{{ json_encode($valor) }}</code>
                                        @else
                                            {{ $valor ?? '(vacío)' }}
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p style="color: #999; font-style: italic;">No hay datos nuevos registrados</p>
                @endif
            </div>

        </div>

    </div>

@endif

<style>
    .badge {
        display: inline-block;
        padding: 0.5rem 1rem;
        border-radius: 4px;
        color: white;
        font-weight: 500;
        font-size: 0.875rem;
    }

    code {
        background-color: #f4f4f4;
        padding: 0.25rem 0.5rem;
        border-radius: 3px;
        font-family: 'Courier New', monospace;
        font-size: 0.9rem;
        word-break: break-word;
    }
</style>

@endsection

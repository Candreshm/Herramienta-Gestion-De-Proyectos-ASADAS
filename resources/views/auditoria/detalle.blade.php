@extends('layouts.app')

@section('title', 'Detalle del registro')

@section('content')

<div class="page-header">
    <div>
        <h2 class="page-title">Detalle del registro #{{ $auditoria->id }}</h2>
    </div>
    @if($auditoria->proyecto)
        <a href="{{ route('auditoria.historial', $auditoria->proyecto->id) }}" class="btn btn-primary">Volver al historial</a>
    @else
        <a href="{{ route('auditoria.index') }}" class="btn btn-primary">Volver</a>
    @endif
</div>

<div class="card">
    <table style="width:100%; border-collapse:collapse;">
        <tr><th style="text-align:left; padding:8px; width:30%; border-bottom:1px solid #eee;">Proyecto</th><td style="padding:8px; border-bottom:1px solid #eee;">{{ $auditoria->proyecto->nombre ?? '—' }}</td></tr>
        <tr><th style="text-align:left; padding:8px; border-bottom:1px solid #eee;">Entidad</th><td style="padding:8px; border-bottom:1px solid #eee;">{{ $auditoria->entidad }} (ID {{ $auditoria->entidad_id }})</td></tr>
        <tr><th style="text-align:left; padding:8px; border-bottom:1px solid #eee;">Acción</th><td style="padding:8px; border-bottom:1px solid #eee;">{{ ucfirst(str_replace('_', ' ', $auditoria->accion)) }}</td></tr>
        <tr><th style="text-align:left; padding:8px; border-bottom:1px solid #eee;">Realizada por</th><td style="padding:8px; border-bottom:1px solid #eee;">{{ $auditoria->usuario->name ?? '—' }} ({{ $auditoria->usuario->email ?? '' }})</td></tr>
        <tr><th style="text-align:left; padding:8px; border-bottom:1px solid #eee;">Fecha y hora</th><td style="padding:8px; border-bottom:1px solid #eee;">{{ $auditoria->created_at->format('d/m/Y H:i:s') }}</td></tr>
        <tr><th style="text-align:left; padding:8px; border-bottom:1px solid #eee; vertical-align:top;">Valor anterior</th><td style="padding:8px; border-bottom:1px solid #eee; white-space:pre-wrap;">{{ $auditoria->valor_anterior ?? '—' }}</td></tr>
        <tr><th style="text-align:left; padding:8px; border-bottom:1px solid #eee; vertical-align:top;">Valor nuevo</th><td style="padding:8px; border-bottom:1px solid #eee; white-space:pre-wrap;">{{ $auditoria->valor_nuevo ?? '—' }}</td></tr>
        <tr><th style="text-align:left; padding:8px; border-bottom:1px solid #eee;">Dirección IP</th><td style="padding:8px; border-bottom:1px solid #eee;">{{ $auditoria->direccion_ip ?? '—' }}</td></tr>
        <tr><th style="text-align:left; padding:8px;">Acción crítica</th><td style="padding:8px;">{{ $auditoria->critica ? 'Sí' : 'No' }}</td></tr>
    </table>
</div>

@endsection
@extends('layouts.app')

@section('title', 'Auditoría Global')

@section('content')

<div class="page-header">
    <div>
        <h2 class="page-title">
            Auditoría Global del Sistema
        </h2>

        <p class="page-subtitle">
            Consulta de acciones realizadas por usuario
        </p>
    </div>

    <div style="display: flex; gap: 0.5rem;">
        <form method="GET" action="{{ route('auditoria.global.exportCsv') }}" style="display: inline;">
            @foreach(request()->query() as $key => $value)
                @if(!empty($value))
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endif
            @endforeach
            <button type="submit" class="btn btn-secondary">
                📊 Exportar CSV
            </button>
        </form>

        <form method="GET" action="{{ route('auditoria.global.exportPdf') }}" style="display: inline;">
            @foreach(request()->query() as $key => $value)
                @if(!empty($value))
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endif
            @endforeach
            <button type="submit" class="btn btn-secondary">
                📄 Exportar PDF
            </button>
        </form>
    </div>
</div>

<div class="card section-spacing">

    <h3 class="section-title">
        Filtros de Búsqueda
    </h3>

    <form method="GET" action="{{ route('auditoria.global.index') }}" class="form-grid">

        <div class="form-group">
            <label for="proyecto_id" class="form-label">Proyecto</label>
            <select id="proyecto_id" name="proyecto_id">
                <option value="">Todos los proyectos</option>
                @foreach($proyectos as $proyecto)
                    <option value="{{ $proyecto->id }}" @selected(request('proyecto_id') == $proyecto->id)>
                        {{ $proyecto->codigo }} - {{ $proyecto->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="accion" class="form-label">Acción</label>
            <select id="accion" name="accion">
                <option value="">Todas las acciones</option>
                @foreach($acciones as $accion)
                    <option value="{{ $accion }}" @selected(request('accion') == $accion)>
                        {{ $accion }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="entidad" class="form-label">Entidad</label>
            <select id="entidad" name="entidad">
                <option value="">Todas las entidades</option>
                @foreach($entidades as $entidad)
                    <option value="{{ $entidad }}" @selected(request('entidad') == $entidad)>
                        {{ $entidad }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="realizado_por_id" class="form-label">Usuario</label>
            <select id="realizado_por_id" name="realizado_por_id">
                <option value="">Todos los usuarios</option>
                @foreach($usuarios as $usuario)
                    <option value="{{ $usuario->id }}" @selected(request('realizado_por_id') == $usuario->id)>
                        {{ $usuario->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="fecha_desde" class="form-label">Desde</label>
            <input type="date" id="fecha_desde" name="fecha_desde" value="{{ request('fecha_desde') }}">
        </div>

        <div class="form-group">
            <label for="fecha_hasta" class="form-label">Hasta</label>
            <input type="date" id="fecha_hasta" name="fecha_hasta" value="{{ request('fecha_hasta') }}">
        </div>

        <div class="form-group">
            <label for="critica" class="form-label">Acción Crítica</label>
            <select id="critica" name="critica">
                <option value="">Todas</option>
                <option value="1" @selected(request('critica') === '1')>Sí (Solo críticas)</option>
                <option value="0" @selected(request('critica') === '0')>No (Solo normales)</option>
            </select>
        </div>

        <div style="display: flex; gap: 0.5rem; align-items: flex-end;">
            <button type="submit" class="btn btn-primary">
                🔍 Buscar
            </button>
            <a href="{{ route('auditoria.global.index') }}" class="btn btn-secondary">
                ✕ Limpiar
            </a>
        </div>

    </form>

</div>

<div class="card section-spacing">

    <h3 class="section-title">
        Resultados ({{ $auditorias->total() }} registros)
    </h3>

    @if($auditorias->count() > 0)

        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Proyecto</th>
                        <th>Acción</th>
                        <th>Entidad</th>
                        <th>Realizado por</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($auditorias as $auditoria)
                        <tr>
                            <td><strong>#{{ $auditoria->id }}</strong></td>
                            <td>
                                {{ $auditoria->proyecto?->codigo ?? 'N/A' }}
                                <br>
                                <small>{{ $auditoria->proyecto?->nombre ?? '' }}</small>
                            </td>
                            <td>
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
                            </td>
                            <td>{{ $auditoria->entidad }}</td>
                            <td>{{ $auditoria->realizadoPor?->name ?? 'N/A' }}</td>
                            <td>{{ $auditoria->created_at->format('d/m/Y H:i:s') }}</td>
                            <td>
                                @if($auditoria->es_critica)
                                    <span class="badge" style="background-color: #dc3545;">
                                        ⚠️ Crítica
                                    </span>
                                @else
                                    <span class="badge" style="background-color: #6c757d;">
                                        Normal
                                    </span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('auditoria.global.show', $auditoria) }}" class="btn btn-sm btn-primary">
                                    👁️ Ver
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Paginación -->
        <div style="margin-top: 2rem; display: flex; justify-content: center;">
            {{ $auditorias->links() }}
        </div>

    @else

        <p class="empty-state">
            No hay registros de auditoría que coincidan con los filtros aplicados.
        </p>

    @endif

</div>

<style>
    .badge {
        display: inline-block;
        padding: 0.5rem 1rem;
        border-radius: 4px;
        color: white;
        font-weight: 500;
        font-size: 0.875rem;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.95rem;
    }

    .data-table th {
        background-color: #f8f9fa;
        padding: 1rem;
        text-align: left;
        font-weight: 600;
        border-bottom: 2px solid #dee2e6;
    }

    .data-table td {
        padding: 1rem;
        border-bottom: 1px solid #dee2e6;
    }

    .data-table tbody tr:hover {
        background-color: #f8f9fa;
    }

    .btn-sm {
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
    }

    .empty-state {
        text-align: center;
        color: #999;
        padding: 2rem;
    }
</style>

@endsection

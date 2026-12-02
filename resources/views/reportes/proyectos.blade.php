@extends('layouts.app')

@section('title', 'Reporte de proyectos')

@section('content')

<div class="page-header">
    <div>
        <h2 class="page-title">Reporte de proyectos</h2>
        <p class="page-subtitle">
            Consulta proyectos según su estado, prioridad y criticidad.
        </p>
    </div>
</div>

<div class="card">
    <h3 class="section-title">Filtros del reporte</h3>

    <form method="GET" action="{{ route('reportes.proyectos') }}">
        <div class="form-grid">

            <div class="form-group">
                <label for="estado">Estado del proyecto</label>
                <select name="estado" id="estado" class="form-control">
                    <option value="">Todos los estados</option>

                    @foreach($estados as $estado)
                        <option
                            value="{{ $estado->id }}"
                            @selected(request('estado') == $estado->id)
                        >
                            {{ $estado->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="prioridad">Prioridad</label>
                <select name="prioridad" id="prioridad" class="form-control">
                    <option value="">Todas las prioridades</option>

                    @foreach($prioridades as $prioridad)
                        <option
                            value="{{ $prioridad }}"
                            @selected(request('prioridad') == $prioridad)
                        >
                            {{ $prioridad }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="criticidad">Criticidad</label>
                <select name="criticidad" id="criticidad" class="form-control">
                    <option value="">Todas las criticidades</option>

                    @foreach($criticidades as $criticidad)
                        <option
                            value="{{ $criticidad }}"
                            @selected(request('criticidad') == $criticidad)
                        >
                            {{ $criticidad }}
                        </option>
                    @endforeach
                </select>
            </div>

        </div>

        <div class="actions">
            <button type="submit" class="btn btn-primary">
                Filtrar reporte
            </button>

            <a href="{{ route('reportes.proyectos') }}" class="btn btn-secondary">
                Limpiar filtros
            </a>
        </div>
    </form>
</div>

<div class="card">
    <div class="page-header">
        <div>
            <h3 class="section-title">Resultados</h3>
            <p class="page-subtitle">
                Proyectos encontrados: {{ $proyectos->total() }}
            </p>
        </div>
    </div>

    @if($proyectos->count() > 0)

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre del proyecto</th>
                        <th>Estado</th>
                        <th>Prioridad</th>
                        <th>Criticidad</th>
                        <th>Nivel de riesgo</th>
                        <th>Costo estimado</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($proyectos as $proyecto)
                        <tr>
                            <td>{{ $proyecto->codigo }}</td>
                            <td>{{ $proyecto->nombre }}</td>
                            <td>{{ $proyecto->estado?->nombre ?? 'Sin estado' }}</td>
                            <td>{{ $proyecto->prioridad ?? 'No definida' }}</td>
                            <td>{{ $proyecto->criticidad ?? 'No definida' }}</td>
                            <td>{{ $proyecto->nivel_riesgo ?? 'No definido' }}</td>
                            <td>
                                @if($proyecto->costo_estimado !== null)
                                    ₡{{ number_format((float) $proyecto->costo_estimado, 2, ',', '.') }}
                                @else
                                    No definido
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pagination-container">
            {{ $proyectos->links() }}
        </div>

    @else

        <div class="alert alert-info">
            No se encontraron proyectos que coincidan con los filtros seleccionados.
        </div>

    @endif
</div>

<div class="actions">
    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
        Volver al panel principal
    </a>
</div>

@endsection

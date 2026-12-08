@extends('layouts.app')

@section('title', 'Reportes institucionales')

@section('content')

<div class="page-header">

    <div>
        <h2 class="page-title">
            Reportes institucionales
        </h2>

        <p class="page-subtitle">
            Estado, prioridad, criticidad, presupuesto
            y avance de los proyectos.
        </p>
    </div>

    <a
        href="{{ route('dashboard') }}"
        class="btn btn-secondary"
    >
        Volver al panel
    </a>

</div>

<div class="card">

    <h3 class="section-title">
        Filtros del reporte
    </h3>

    <form
        method="GET"
        action="{{ route('reportes.index') }}"
    >

        <div class="project-filters">

            <div class="form-group">

                <label
                    for="buscar"
                    class="form-label"
                >
                    Buscar
                </label>

                <input
                    type="text"
                    id="buscar"
                    name="buscar"
                    value="{{ request('buscar') }}"
                    placeholder="Código o nombre"
                >

            </div>

            <div class="form-group">

                <label
                    for="estado"
                    class="form-label"
                >
                    Estado
                </label>

                <select
                    id="estado"
                    name="estado"
                >

                    <option value="">
                        Todos
                    </option>

                    @foreach($estados as $estado)

                        <option
                            value="{{ $estado->id }}"
                            @selected(
                                request('estado')
                                == $estado->id
                            )
                        >
                            {{ $estado->nombre }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div class="form-group">

                <label
                    for="prioridad"
                    class="form-label"
                >
                    Prioridad
                </label>

                <select
                    id="prioridad"
                    name="prioridad"
                >

                    <option value="">
                        Todas
                    </option>

                    @foreach(
                        ['Baja', 'Media', 'Alta']
                        as $prioridad
                    )

                        <option
                            value="{{ $prioridad }}"
                            @selected(
                                request('prioridad')
                                === $prioridad
                            )
                        >
                            {{ $prioridad }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div class="form-group">

                <label
                    for="criticidad"
                    class="form-label"
                >
                    Criticidad
                </label>

                <select
                    id="criticidad"
                    name="criticidad"
                >

                    <option value="">
                        Todas
                    </option>

                    @foreach(
                        ['Baja', 'Media', 'Alta']
                        as $criticidad
                    )

                        <option
                            value="{{ $criticidad }}"
                            @selected(
                                request('criticidad')
                                === $criticidad
                            )
                        >
                            {{ $criticidad }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div class="project-filter-actions">

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Aplicar
                </button>

                <a
                    href="{{ route('reportes.index') }}"
                    class="btn btn-secondary"
                >
                    Limpiar
                </a>

            </div>

        </div>

    </form>

</div>


<div class="report-summary-grid section-spacing">

    <div class="detail-field">

        <span class="detail-label">
            Proyectos
        </span>

        <span class="report-value">
            {{ $totalProyectos }}
        </span>

    </div>


    <div class="detail-field">

        <span class="detail-label">
            Costo estimado
        </span>

        <span class="report-value">
            ₡{{ number_format(
                $costoEstimadoTotal,
                2
            ) }}
        </span>

    </div>


    <div class="detail-field">

        <span class="detail-label">
            Presupuesto disponible
        </span>

        <span class="report-value">
            ₡{{ number_format(
                $presupuestoDisponibleTotal,
                2
            ) }}
        </span>

    </div>


    <div class="detail-field">

        <span class="detail-label">
            Con presupuesto suficiente
        </span>

        <span class="report-value">
            {{ $presupuestoSuficiente }}
        </span>

    </div>


    <div class="detail-field">

        <span class="detail-label">
            Avance promedio
        </span>

        <span class="report-value">
            {{ number_format(
                $avancePromedio,
                1
            ) }} %
        </span>

    </div>

</div>


<div class="report-groups section-spacing">

    <div class="card">

        <h3 class="section-title">
            Proyectos por estado
        </h3>

        <table>

            <thead>
                <tr>
                    <th>Estado</th>
                    <th>Cantidad</th>
                </tr>
            </thead>

            <tbody>

                @forelse($porEstado as $estado => $cantidad)

                    <tr>
                        <td>{{ $estado }}</td>
                        <td>{{ $cantidad }}</td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="2">
                            Sin datos.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    <div class="card">

        <h3 class="section-title">
            Proyectos por prioridad
        </h3>

        <table>

            <thead>
                <tr>
                    <th>Prioridad</th>
                    <th>Cantidad</th>
                </tr>
            </thead>

            <tbody>

                @forelse(
                    $porPrioridad
                    as $prioridad => $cantidad
                )

                    <tr>
                        <td>{{ $prioridad }}</td>
                        <td>{{ $cantidad }}</td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="2">
                            Sin datos.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    <div class="card">

        <h3 class="section-title">
            Proyectos por criticidad
        </h3>

        <table>

            <thead>
                <tr>
                    <th>Criticidad</th>
                    <th>Cantidad</th>
                </tr>
            </thead>

            <tbody>

                @forelse(
                    $porCriticidad
                    as $criticidad => $cantidad
                )

                    <tr>
                        <td>{{ $criticidad }}</td>
                        <td>{{ $cantidad }}</td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="2">
                            Sin datos.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>


<div class="card section-spacing">

    <h3 class="section-title">
        Reporte presupuestario y de avance
    </h3>

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>Proyecto</th>
                    <th>Estado</th>
                    <th>Prioridad</th>
                    <th>Criticidad</th>
                    <th>Costo estimado</th>
                    <th>Disponible</th>
                    <th>Presupuesto</th>
                    <th>Avance</th>
                </tr>
            </thead>

            <tbody>

                @forelse($proyectos as $proyecto)

                    @php
                        $validacion =
                            $proyecto
                                ->validacionPresupuestaria;

                        $suficiente =
                            $validacion
                            ? $validacion
                                ->tienePresupuestoSuficiente()
                            : null;
                    @endphp

                    <tr>

                        <td>

                            <a
                                href="{{ route(
                                    'proyectos.show',
                                    $proyecto
                                ) }}"
                            >
                                <strong>
                                    {{ $proyecto->codigo }}
                                </strong>
                            </a>

                            <div class="form-help">
                                {{ $proyecto->nombre }}
                            </div>

                        </td>

                        <td>
                            {{ $proyecto
                                ->estado
                                ?->nombre
                                ?? 'Sin estado'
                            }}
                        </td>

                        <td>
                            {{ $proyecto->prioridad
                                ?: 'Sin definir'
                            }}
                        </td>

                        <td>
                            {{ $proyecto->criticidad
                                ?: 'Sin definir'
                            }}
                        </td>

                        <td>
                            ₡{{ number_format(
                                (float)
                                $proyecto
                                    ->costo_estimado,
                                2
                            ) }}
                        </td>

                        <td>

                            @if($validacion)

                                ₡{{ number_format(
                                    (float)
                                    $validacion
                                        ->monto_disponible,
                                    2
                                ) }}

                            @else

                                Sin validar

                            @endif

                        </td>

                        <td>

                            @if($suficiente === true)

                                <span
                                    class="badge badge-success"
                                >
                                    Suficiente
                                </span>

                            @elseif($suficiente === false)

                                <span
                                    class="badge badge-danger"
                                >
                                    Insuficiente
                                </span>

                            @else

                                <span
                                    class="badge badge-neutral"
                                >
                                    Sin validar
                                </span>

                            @endif

                        </td>

                        <td>

                            @if($proyecto->ultimoAvance)

                                <strong>
                                    {{
                                        $proyecto
                                            ->ultimoAvance
                                            ->porcentaje_avance
                                    }} %
                                </strong>

                                <div class="form-help">
                                    {{
                                        $proyecto
                                            ->ultimoAvance
                                            ->fecha
                                            ?->format('d/m/Y')
                                    }}
                                </div>

                            @else

                                Sin avance

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="8">

                            <div class="empty-state">
                                No hay proyectos que coincidan
                                con los filtros seleccionados.
                            </div>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="pagination-wrapper">
        {{ $proyectos->links() }}
    </div>

</div>

@endsection
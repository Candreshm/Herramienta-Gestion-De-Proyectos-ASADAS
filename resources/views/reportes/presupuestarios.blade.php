@extends('layouts.app')

@section('title', 'Reporte presupuestario y de avance')

@section('content')

<div class="page-header">
    <div>
        <h2 class="page-title">
            Reporte presupuestario y de avance
        </h2>

        <p class="page-subtitle">
            Consulta los recursos disponibles y el avance registrado
            de los proyectos.
        </p>
    </div>
</div>

<div class="card">

    <h3 class="section-title">Resumen del reporte</h3>

    <p>
        Total de proyectos registrados:
        <strong>{{ $proyectos->count() }}</strong>
    </p>

    @php
        $proyectosConPresupuesto = $proyectos->filter(
            fn($proyecto) => $proyecto->validacionPresupuestaria !== null
        )->count();

        $proyectosConAvance = $proyectos->filter(
            fn($proyecto) => $proyecto->avances->isNotEmpty()
        )->count();
    @endphp

    <p>
        Proyectos con información presupuestaria:
        <strong>{{ $proyectosConPresupuesto }}</strong>
    </p>

    <p>
        Proyectos con avances registrados:
        <strong>{{ $proyectosConAvance }}</strong>
    </p>

</div>

<div class="card">

    <h3 class="section-title">Detalle presupuestario y de avance</h3>

    @if($proyectos->isNotEmpty())

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Proyecto</th>
                        <th>Costo estimado</th>
                        <th>Monto disponible</th>
                        <th>Avance</th>
                        <th>Fecha del último avance</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($proyectos as $proyecto)
                        @php
                            $presupuesto = $proyecto->validacionPresupuestaria;
                            $ultimoAvance = $proyecto->avances->first();
                        @endphp

                        <tr>
                            <td>{{ $proyecto->codigo }}</td>

                            <td>{{ $proyecto->nombre }}</td>

                            <td>
                                @if($proyecto->costo_estimado !== null)
                                    ₡{{ number_format((float) $proyecto->costo_estimado, 2, ',', '.') }}
                                @else
                                    Sin información
                                @endif
                            </td>

                            <td>
                                @if($presupuesto)
                                    ₡{{ number_format((float) $presupuesto->monto_disponible, 2, ',', '.') }}
                                @else
                                    Sin información
                                @endif
                            </td>

                            <td>
                                @if($ultimoAvance)
                                    {{ $ultimoAvance->porcentaje_avance }}%
                                @else
                                    Sin información
                                @endif
                            </td>

                            <td>
                                @if($ultimoAvance)
                                    {{ $ultimoAvance->fecha?->format('d/m/Y') ?? 'Sin información' }}
                                @else
                                    Sin información
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @else

        <div class="alert alert-info">
            No hay proyectos registrados para generar el reporte.
        </div>

    @endif

    @if($proyectos->isNotEmpty() && $proyectosConPresupuesto === 0 && $proyectosConAvance === 0)
        <div class="alert alert-info">
            No hay información presupuestaria ni de avance disponible
            para los proyectos registrados.
        </div>
    @endif

</div>

<div class="actions">
    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
        Volver al panel principal
    </a>
</div>

@endsection

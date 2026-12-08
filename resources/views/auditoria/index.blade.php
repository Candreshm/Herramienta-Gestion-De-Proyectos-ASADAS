@extends('layouts.app')

@section('title', 'Historial del proyecto')

@section('content')

<div class="page-header">
    <div>
        <h2 class="page-title">
            Historial del proyecto
        </h2>

        <p class="page-subtitle">
            {{ $proyecto->codigo }}
            —
            {{ $proyecto->nombre }}
        </p>
    </div>

    <a
        href="{{ route('proyectos.show', $proyecto) }}"
        class="btn btn-secondary"
    >
        Volver al proyecto
    </a>
</div>

<div class="card">

    <h3 class="section-title">
        Filtros
    </h3>

    <form
        method="GET"
        action="{{ route(
            'proyectos.auditoria.index',
            $proyecto
        ) }}"
    >

        <div class="form-grid">

            <div class="form-group">
                <label
                    for="accion"
                    class="form-label"
                >
                    Acción
                </label>

                <select
                    id="accion"
                    name="accion"
                >
                    <option value="">
                        Todas
                    </option>

                    @foreach($acciones as $accion)

                        <option
                            value="{{ $accion }}"
                            @selected(
                                request('accion')
                                === $accion
                            )
                        >
                            {{ $accion }}
                        </option>

                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label
                    for="critica"
                    class="form-label"
                >
                    Tipo de acción
                </label>

                <select
                    id="critica"
                    name="critica"
                >
                    <option value="">
                        Todas
                    </option>

                    <option
                        value="1"
                        @selected(request('critica') === '1')
                    >
                        Críticas
                    </option>

                    <option
                        value="0"
                        @selected(request('critica') === '0')
                    >
                        No críticas
                    </option>
                </select>
            </div>

        </div>

        <div class="form-actions">

            <button
                type="submit"
                class="btn btn-primary"
            >
                Filtrar
            </button>

            <a
                href="{{ route(
                    'proyectos.auditoria.index',
                    $proyecto
                ) }}"
                class="btn btn-secondary"
            >
                Limpiar
            </a>

        </div>

    </form>

</div>

<div class="card section-spacing">

    <h3 class="section-title">
        Historial de acciones
    </h3>

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Acción</th>
                    <th>Descripción</th>
                    <th>Realizado por</th>
                    <th>Tipo</th>
                </tr>
            </thead>

            <tbody>

                @forelse($auditorias as $auditoria)

                    <tr>

                        <td>
                            {{ $auditoria
                                ->created_at
                                ?->format('d/m/Y H:i')
                            }}
                        </td>

                        <td>
                            <strong>
                                {{ $auditoria->accion }}
                            </strong>
                        </td>

                        <td>
                            {{ $auditoria->descripcion }}
                        </td>

                        <td>
                            {{ $auditoria
                                ->realizadoPor
                                ?->name
                                ?? 'Sin usuario'
                            }}
                        </td>

                        <td>

                            @if($auditoria->es_critica)

                                <span class="badge badge-danger">
                                    Crítica
                                </span>

                            @else

                                <span class="badge badge-neutral">
                                    Normal
                                </span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                No hay acciones registradas
                                para este proyecto.
                            </div>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="pagination-wrapper">
        {{ $auditorias->links() }}
    </div>

</div>

@endsection
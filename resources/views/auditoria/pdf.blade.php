<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Auditoría Global</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            color: #333;
        }

        h1 {
            color: #2c3e50;
            border-bottom: 3px solid #3498db;
            padding-bottom: 10px;
            text-align: center;
        }

        .header-info {
            background-color: #ecf0f1;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .header-info p {
            margin: 5px 0;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        thead {
            background-color: #34495e;
            color: white;
        }

        th {
            padding: 12px;
            text-align: left;
            font-weight: bold;
            border-bottom: 2px solid #2c3e50;
        }

        td {
            padding: 10px 12px;
            border-bottom: 1px solid #bdc3c7;
        }

        tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        tbody tr:hover {
            background-color: #ecf0f1;
        }

        .accion-creado {
            color: #27ae60;
            font-weight: bold;
        }

        .accion-actualizado {
            color: #f39c12;
            font-weight: bold;
        }

        .accion-eliminado {
            color: #e74c3c;
            font-weight: bold;
        }

        .critica {
            background-color: #ffe6e6;
            color: #c0392b;
            font-weight: bold;
            padding: 2px 8px;
            border-radius: 3px;
        }

        .normal {
            background-color: #ecf0f1;
            color: #7f8c8d;
            padding: 2px 8px;
            border-radius: 3px;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            color: #95a5a6;
            font-size: 12px;
            border-top: 1px solid #bdc3c7;
            padding-top: 10px;
        }

        .total-records {
            font-size: 16px;
            margin-top: 20px;
            padding: 10px;
            background-color: #d5f4e6;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<h1>📊 Reporte de Auditoría Global del Sistema</h1>

<div class="header-info">
    <p><strong>Fecha de Generación:</strong> {{ now()->format('d/m/Y H:i:s') }}</p>
    <p><strong>Total de Registros:</strong> {{ count($auditorias) }}</p>
    <p><strong>Período:</strong> Registros disponibles en el sistema</p>
</div>

@if(count($auditorias) > 0)

    <table>
        <thead>
            <tr>
                <th style="width: 8%;">ID</th>
                <th style="width: 15%;">Proyecto</th>
                <th style="width: 10%;">Acción</th>
                <th style="width: 12%;">Entidad</th>
                <th style="width: 15%;">Realizado por</th>
                <th style="width: 18%;">Fecha y Hora</th>
                <th style="width: 12%;">Estatus</th>
            </tr>
        </thead>
        <tbody>
            @foreach($auditorias as $auditoria)
                <tr>
                    <td>#{{ $auditoria->id }}</td>
                    <td>
                        {{ $auditoria->proyecto?->codigo ?? 'N/A' }}
                        <br>
                        <small>{{ $auditoria->proyecto?->nombre ?? 'Sin proyecto' }}</small>
                    </td>
                    <td>
                        <span class="
                            @if($auditoria->accion === 'Creado')
                                accion-creado
                            @elseif($auditoria->accion === 'Actualizado')
                                accion-actualizado
                            @elseif($auditoria->accion === 'Eliminado')
                                accion-eliminado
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
                            <span class="critica">⚠️ Crítica</span>
                        @else
                            <span class="normal">Normal</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total-records">
        <strong>Total de registros mostrados:</strong> {{ count($auditorias) }}
    </div>

@else

    <div style="text-align: center; padding: 30px; color: #95a5a6;">
        <p>No hay registros de auditoría para mostrar.</p>
    </div>

@endif

<div class="footer">
    <p>Este reporte ha sido generado automáticamente por el sistema de auditoría.</p>
    <p>© {{ now()->year }} - Herramienta de Gestión de Proyectos ASADAS</p>
</div>

</body>
</html>

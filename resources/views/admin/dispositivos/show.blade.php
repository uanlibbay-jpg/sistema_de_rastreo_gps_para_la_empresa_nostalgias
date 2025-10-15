@extends('adminlte::page')

@section('title', 'Detalle Dispositivo')

@section('content_header')
    <h1>Detalle del Dispositivo</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-3">IMEI</dt>
            <dd class="col-sm-9">{{ $dispositivo->imei }}</dd>

            <dt class="col-sm-3">Número de Serie</dt>
            <dd class="col-sm-9">{{ $dispositivo->numero_serie ?? '-' }}</dd>

            <dt class="col-sm-3">Tipo</dt>
            <dd class="col-sm-9">{{ $dispositivo->tipo }}</dd>

            <dt class="col-sm-3">Estado</dt>
            <dd class="col-sm-9">{{ ucfirst($dispositivo->estado) }}</dd>

            <dt class="col-sm-3">Asignado a</dt>
            <dd class="col-sm-9">
                @if($dispositivo->vehiculo)
                    Vehículo: <strong>{{ $dispositivo->vehiculo->placa }}</strong>
                    @if($dispositivo->vehiculo->conductor)
                        — Móvil: {{ $dispositivo->vehiculo->conductor->numero_movil }}
                        / {{ $dispositivo->vehiculo->conductor->nombre }} {{ $dispositivo->vehiculo->conductor->apellido }}
                    @endif
                @else
                    <em>Sin asignar</em>
                @endif
            </dd>

            <dt class="col-sm-3">Asignado el</dt>
            <dd class="col-sm-9">{{ $dispositivo->asignado_at ? $dispositivo->asignado_at->format('Y-m-d H:i') : '-' }}</dd>

            <dt class="col-sm-3">Descripción</dt>
            <dd class="col-sm-9">{{ $dispositivo->descripcion ?? '-' }}</dd>
        </dl>

        <a class="btn btn-warning" href="{{ route('admin.dispositivos.edit', $dispositivo) }}">Editar</a>
        <a class="btn btn-secondary" href="{{ route('admin.dispositivos.index') }}">Volver</a>
    </div>
</div>
@stop

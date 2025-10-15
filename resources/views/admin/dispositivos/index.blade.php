@extends('adminlte::page')

@section('title', 'Dispositivos')

@section('content_header')
    <h1>Dispositivos GPS</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.dispositivos.index') }}" class="d-flex" style="gap:.5rem">
            <input type="text" name="q" value="{{ $q ?? '' }}" class="form-control" placeholder="Buscar por IMEI, serie, tipo, estado...">
            <button class="btn btn-primary">Buscar</button>
            <a href="{{ route('admin.dispositivos.create') }}" class="btn btn-success">Registrar dispositivo</a>
        </form>

        @if(session('success'))
            <div class="alert alert-success mt-3">{{ session('success') }}</div>
        @endif

        @if($dispositivos->count() === 0)
            <div class="alert alert-info mt-3">No hay dispositivos registrados.</div>
        @else
            <div class="table-responsive mt-3">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>IMEI</th>
                            <th>Serie</th>
                            <th>Tipo</th>
                            <th>Estado</th>
                            <th>Vehículo</th>
                            <th>Asignado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dispositivos as $d)
                        <tr>
                            <td>{{ $d->imei }}</td>
                            <td>{{ $d->numero_serie }}</td>
                            <td>{{ $d->tipo }}</td>
                            <td><span class="badge badge-{{ $d->estado === 'activo' ? 'success' : ($d->estado === 'inactivo' ? 'secondary' : 'warning') }}">
                                {{ ucfirst($d->estado) }}</span></td>
                            <td>
                                @if($d->vehiculo)
                                    {{ $d->vehiculo->placa }}
                                    @if($d->vehiculo->conductor)
                                        — {{ $d->vehiculo->conductor->numero_movil }} / {{ $d->vehiculo->conductor->nombre }} {{ $d->vehiculo->conductor->apellido }}
                                    @endif
                                @else
                                    <em>Sin asignar</em>
                                @endif
                            </td>
                            <td>{{ $d->asignado_at ? $d->asignado_at->format('Y-m-d H:i') : '-' }}</td>
                            <td class="d-flex" style="gap:.25rem">
                                <a class="btn btn-sm btn-info" href="{{ route('admin.dispositivos.show', $d) }}">Ver</a>
                                <a class="btn btn-sm btn-warning" href="{{ route('admin.dispositivos.edit', $d) }}">Editar</a>
                                <form action="{{ route('admin.dispositivos.destroy', $d) }}" method="POST" onsubmit="return confirm('¿Eliminar dispositivo?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $dispositivos->links() }}
            </div>
        @endif
    </div>
</div>
@stop

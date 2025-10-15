@extends('adminlte::page')

@section('title', 'Vehículos')

@section('content_header')
    <h1>Vehículos</h1>
    <hr>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <div class="mb-3 d-flex justify-content-between">
            <form method="GET" action="{{ route('admin.vehiculos.index') }}" class="d-flex" style="gap:.5rem">
                <input type="text" name="q" value="{{ $q ?? '' }}" class="form-control" placeholder="Buscar por placa, móvil, marca, modelo...">
                <button class="btn btn-primary">Buscar</button>
            </form>

            <a href="{{ route('admin.vehiculos.create') }}" class="btn btn-success">
                <i class="fas fa-plus"></i> Nuevo Vehículo
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($vehiculos->count() === 0)
            <div class="alert alert-info">No hay vehículos registrados.</div>
        @else
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Foto</th>
                            <th>Placa</th>
                            <th>Móvil</th>
                            <th>Marca</th>
                            <th>Modelo</th>
                            <th>Tipo</th>
                            <th>Color</th>
                            <th>Conductor</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($vehiculos as $v)
                        <tr>
                            <td>{{ $v->id }}</td>
                            <td>
                                <img src="{{ $v->foto_url }}" alt="foto" style="height:48px; width:64px; object-fit:cover; border-radius:6px; border:1px solid #eee;">
                            </td>
                            <td>{{ $v->placa }}</td>
                            <td>{{ $v->numero_movil }}</td>
                            <td>{{ $v->marca }}</td>
                            <td>{{ $v->modelo }}</td>
                            <td>{{ $v->tipo }}</td>
                            <td>{{ $v->color }}</td>
                            <td>
                                @if($v->conductor)
                                    {{ $v->conductor->nombre }} {{ $v->conductor->apellido }}
                                @else
                                    <span class="badge badge-secondary">Sin asignar</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <a href="{{ route('admin.vehiculos.show', $v->id) }}" class="btn btn-xs btn-info">Ver</a>
                                <a href="{{ route('admin.vehiculos.edit', $v->id) }}" class="btn btn-xs btn-warning">Editar</a>
                                <form action="{{ route('admin.vehiculos.destroy', $v->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('¿Eliminar vehículo?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-xs btn-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $vehiculos->links() }}
        @endif
    </div>
</div>
@stop

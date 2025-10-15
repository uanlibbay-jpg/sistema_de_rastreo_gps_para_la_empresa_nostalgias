@extends('adminlte::page')

@section('title', 'Conductores')

@section('content_header')
    <h1>Conductores</h1>
@stop

@section('content')
    <div class="mb-3 d-flex justify-content-between">
        <form method="GET" action="{{ route('admin.conductores.index') }}" class="d-flex" style="gap:.5rem">
            <input type="text" name="q" value="{{ $q ?? '' }}" class="form-control" placeholder="Buscar por nombre, CI o móvil">
            <button class="btn btn-primary">Buscar</button>
        </form>

        <a href="{{ route('admin.conductores.create') }}" class="btn btn-success">
            <i class="fas fa-plus"></i> Nuevo Conductor
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($conductores->count() === 0)
        <div class="alert alert-info">No hay conductores registrados.</div>
    @else
        <div class="row">
            @foreach($conductores as $c)
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <img
                              src="{{ $c->foto ? asset('storage/'.$c->foto) : 'https://via.placeholder.com/120x120?text=Sin+foto' }}"
                              alt="Foto" class="img-circle" width="120" height="120">
                            <h5 class="mt-2 mb-0">{{ $c->nombre }} {{ $c->apellido }}</h5>
                            <small>CI: {{ $c->ci }} · Móvil: {{ $c->numero_movil ?: '-' }}</small>

                            <div class="mt-3 d-flex justify-content-center" style="gap:.5rem">
                                <a href="{{ route('admin.conductores.show', $c->id) }}" class="btn btn-xs btn-secondary">Ver</a>
                                <a href="{{ route('admin.conductores.edit', $c->id) }}" class="btn btn-xs btn-primary">Editar</a>
                                <form method="POST" action="{{ route('admin.conductores.destroy', $c->id) }}"
                                      onsubmit="return confirm('¿Eliminar conductor?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-xs btn-danger">Eliminar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-3">
            {{ $conductores->links() }} <!-- CORREGIDO: conductors -> conductores -->
        </div>
    @endif
@stop
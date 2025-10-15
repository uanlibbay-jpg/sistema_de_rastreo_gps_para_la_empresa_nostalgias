@extends('adminlte::page')

@section('title', 'Operadoras')

@section('content_header')
    <h1>Lista de Operadoras</h1>
@stop

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.operadoras.create') }}" class="btn btn-primary">
            Registrar nueva
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($operadoras->count() === 0)
        <div class="alert alert-info">No hay operadoras registradas.</div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="thead-light">
                    <tr>
                        <th style="width:72px;">Foto</th>
                        <th>Nombre</th>
                        <th>CI</th>
                        <th>Celular</th>
                        <th>Fecha ingreso</th>
                        <th>Horario</th>
                        <th>Cuenta</th> {{-- << NUEVO --}}
                        <th style="width:170px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($operadoras as $op)
                        <tr>
                            <td>
                                @if($op->foto)
                                    <img src="{{ asset('storage/'.$op->foto) }}" alt="Foto" style="height:56px; border-radius:8px;">
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>{{ $op->nombre }} {{ $op->apellido }}</td>
                            <td>{{ $op->ci }}</td>
                            <td>{{ $op->celular ?: '—' }}</td>
                            <td>{{ $op->fecha_ingreso }}</td>
                            <td>{{ $op->horario ?? $op->horario_trabajo ?? '—' }}</td>
                            <td>
                                {{-- Cuenta (email/usuario) desde la relación user si existe --}}
                                {{ optional($op->user)->email ?? optional($op->user)->username ?? '—' }}
                            </td>
                            <td>
                                <a href="{{ route('admin.operadoras.edit', $op) }}" class="btn btn-warning btn-sm">
                                    Editar
                                </a>
                                <form action="{{ route('admin.operadoras.destroy', $op) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('¿Eliminar operadora?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $operadoras->links() }}
    @endif
@stop

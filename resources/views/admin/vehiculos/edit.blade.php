@extends('adminlte::page')

@section('title', 'Editar Vehículo')

@section('content_header')
    <h1>Editar Vehículo</h1>
    <hr>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.vehiculos.update', $vehiculo->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            @include('admin.vehiculos.partials.form', ['vehiculo' => $vehiculo, 'conductores' => $conductores])
            <button class="btn btn-primary">Actualizar</button>
            <a href="{{ route('admin.vehiculos.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@stop

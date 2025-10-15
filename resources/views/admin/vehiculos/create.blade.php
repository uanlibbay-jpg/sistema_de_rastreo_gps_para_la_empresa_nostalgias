@extends('adminlte::page')

@section('title', 'Registrar Vehículo')

@section('content_header')
    <h1>Registrar Vehículo</h1>
    <hr>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.vehiculos.store') }}" method="POST" enctype="multipart/form-data">
            @include('admin.vehiculos.partials.form', ['vehiculo' => new \App\Models\Vehiculo(), 'conductores' => $conductores])
            <button class="btn btn-primary">Guardar</button>
            <a href="{{ route('admin.vehiculos.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@stop

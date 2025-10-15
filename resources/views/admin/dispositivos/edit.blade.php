@extends('adminlte::page')

@section('title', 'Editar Dispositivo')

@section('content_header')
    <h1>Editar Dispositivo</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.dispositivos.update', $dispositivo) }}">
            @csrf @method('PUT')
            @include('admin.dispositivos.partials.form', ['mode' => 'edit'])
            <button class="btn btn-primary">Actualizar</button>
            <a href="{{ route('admin.dispositivos.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@stop

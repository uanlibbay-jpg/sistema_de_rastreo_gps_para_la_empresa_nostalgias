@extends('adminlte::page')

@section('title', 'Registrar Dispositivo')

@section('content_header')
    <h1>Registrar Dispositivo</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.dispositivos.store') }}">
            @csrf
            @include('admin.dispositivos.partials.form', ['mode' => 'create'])
            <button class="btn btn-primary">Guardar</button>
            <a href="{{ route('admin.dispositivos.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@stop

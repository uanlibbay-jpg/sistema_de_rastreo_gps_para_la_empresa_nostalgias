@extends('adminlte::page')

@section('title', 'Detalle Vehículo')

@section('content_header')
    <h1>Detalle del Vehículo</h1>
    <hr>
@stop

@section('content')
<div class="card">
  <div class="card-body">

    <div class="row">
      <div class="col-md-8">
        <dl class="row">
          <dt class="col-sm-4">Placa</dt>
          <dd class="col-sm-8">{{ $vehiculo->placa }}</dd>

          <dt class="col-sm-4">Nº Móvil</dt>
          <dd class="col-sm-8">{{ $vehiculo->numero_movil }}</dd>

          <dt class="col-sm-4">Marca / Modelo / Tipo</dt>
          <dd class="col-sm-8">{{ $vehiculo->marca }} / {{ $vehiculo->modelo }} / {{ $vehiculo->tipo }}</dd>

          <dt class="col-sm-4">Color</dt>
          <dd class="col-sm-8">{{ $vehiculo->color }}</dd>

          <dt class="col-sm-4">Conductor</dt>
          <dd class="col-sm-8">
            @if($vehiculo->conductor)
              {{ $vehiculo->conductor->nombre }} {{ $vehiculo->conductor->apellido }} (Móvil {{ $vehiculo->conductor->numero_movil }})
            @else
              <span class="badge badge-secondary">Sin asignar</span>
            @endif
          </dd>
        </dl>

        <a href="{{ route('admin.vehiculos.edit', $vehiculo->id) }}" class="btn btn-warning">Editar</a>
        <a href="{{ route('admin.vehiculos.index') }}" class="btn btn-secondary">Volver</a>
      </div>

      <div class="col-md-4 text-center">
        <img src="{{ $vehiculo->foto_url }}" style="max-height:220px; border:1px solid #eee; padding:3px; border-radius:8px;">
      </div>
    </div>

  </div>
</div>
@stop

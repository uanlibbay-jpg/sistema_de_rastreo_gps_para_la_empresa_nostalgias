{{-- resources/views/admin/moviles/show.blade.php --}}
@extends('adminlte::page')

@section('title','Detalle del Móvil')

@section('content_header')
  <h1>Detalle del Móvil</h1>
  <hr>
@stop

@section('content')
@php
  $v   = $conductor->vehiculo;
  $dev = optional($v)->dispositivo;

  $fotoChofer = $conductor->foto ? asset('storage/'.$conductor->foto) : null;
  $choferFallback = 'https://ui-avatars.com/api/?name='.urlencode($conductor->nombre.' '.$conductor->apellido).'&background=0D8ABC&color=fff';

  $fotoVehiculo = $v?->foto ? asset('storage/'.$v->foto) : null;

  // Cuenta (username o email si existe relación user)
  $cuenta = optional($conductor->user)->username
         ?? optional($conductor->user)->email
         ?? '—';
@endphp

<div class="row">
  {{-- Conductor --}}
  <div class="col-md-4">
    <x-adminlte-card title="Conductor" theme="primary" icon="fas fa-user-tie">
      <div class="d-flex align-items-center mb-3">
        <img
          src="{{ $fotoChofer ?: $choferFallback }}"
          alt="Foto del chofer"
          style="width:72px;height:72px;border-radius:999px;object-fit:cover;margin-right:12px;border:3px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,.12);">
        <div>
          <div class="h5 mb-0" style="font-weight:800;">
            {{ $conductor->nombre }} {{ $conductor->apellido }}
          </div>
          <small class="text-muted">MÓVIL {{ $conductor->numero_movil ?? '—' }}</small>
        </div>
      </div>

      <dl class="mb-0">
        <dt>CI</dt>
        <dd>{{ $conductor->ci ?? '—' }}</dd>

        <dt>Celular</dt>
        <dd>{{ $conductor->celular ?? '—' }}</dd>

        <dt>Cuenta</dt>
        <dd>{{ $cuenta }}</dd>
      </dl>
    </x-adminlte-card>
  </div>

  {{-- Vehículo --}}
  <div class="col-md-4">
    <x-adminlte-card title="Vehículo" theme="info" icon="fas fa-car">
      @if($v)
        @if($fotoVehiculo)
          <div class="mb-3">
            <img src="{{ $fotoVehiculo }}" alt="Foto del vehículo"
                 style="width:100%;max-height:180px;object-fit:cover;border-radius:10px;">
          </div>
        @endif

        <dl class="mb-0">
          <dt>Placa</dt>
          <dd>{{ $v->placa }}</dd>

          <dt>Marca / Modelo / Tipo</dt>
          <dd>{{ $v->marca }} / {{ $v->modelo }} / {{ $v->tipo }}</dd>

          <dt>Color</dt>
          <dd>{{ $v->color }}</dd>

          <dt>N° Móvil</dt>
          <dd>{{ $v->numero_movil }}</dd>
        </dl>
      @else
        <em>Sin vehículo asignado.</em>
      @endif
    </x-adminlte-card>
  </div>

  {{-- Dispositivo GPS --}}
  <div class="col-md-4">
    <x-adminlte-card title="Dispositivo GPS" theme="success" icon="fas fa-satellite-dish">
      @if($dev)
        <dl class="mb-0">
          <dt>IMEI</dt>
          <dd>{{ $dev->imei ?? '—' }}</dd>

          <dt>N° Serie</dt>
          <dd>{{ $dev->numero_serie ?? '—' }}</dd>

          <dt>Tipo</dt>
          <dd>{{ $dev->tipo ?? '—' }}</dd>

          <dt>Estado</dt>
          <dd>{{ $dev->estado ? ucfirst($dev->estado) : '—' }}</dd>

          @if(!empty($dev->asignado_at))
            <dt>Asignado</dt>
            {{-- Si asignado_at es Carbon, formatea; si no, muéstralo tal cual --}}
            <dd>
              {{ $dev->asignado_at instanceof \Illuminate\Support\Carbon
                  ? $dev->asignado_at->format('d/m/Y H:i')
                  : $dev->asignado_at }}
            </dd>
          @endif
        </dl>
      @else
        <em>Sin dispositivo asignado.</em>
      @endif
    </x-adminlte-card>
  </div>
</div>

<div class="mt-2">
  <a href="{{ route('admin.moviles') }}" class="btn btn-secondary">
    <i class="fas fa-arrow-left"></i> Volver al listado
  </a>
</div>
@stop

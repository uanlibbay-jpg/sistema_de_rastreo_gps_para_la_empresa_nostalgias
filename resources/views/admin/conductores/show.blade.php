{{-- resources/views/admin/conductores/show.blade.php --}}
@extends('adminlte::page')

@section('title', 'Detalle del chofer')

@section('content_header')
  <h1>Detalle del chofer</h1>
@stop

@section('content')

  <div class="row">
    {{-- Columna principal con datos del chofer --}}
    <div class="col-md-8">
      <x-adminlte-card title="{{ $conductor->nombre }} {{ $conductor->apellido }}" theme="info" icon="fas fa-user">
        <div class="row">
          <div class="col-md-4 text-center">
            @if($conductor->foto)
              <img src="{{ asset('storage/'.$conductor->foto) }}" class="img-fluid rounded mb-2" style="max-width:220px">
            @else
              <i class="fas fa-user-circle fa-7x text-muted mb-2"></i>
            @endif
          </div>
          <div class="col-md-8">
            <p class="mb-1"><b>CI:</b> {{ $conductor->ci }}</p>
            <p class="mb-1"><b>Licencia:</b> {{ $conductor->licencia ?: '—' }}</p>
            <p class="mb-1"><b>Celular:</b> {{ $conductor->celular ?: '—' }}</p>
            <p class="mb-1"><b>Número de móvil:</b> {{ $conductor->numero_movil ?: '—' }}</p>

            {{-- Si tienes relaciones, muéstralas aquí, por ejemplo vehículo/dispositivo --}}
            @if(optional($conductor->vehiculo)->placa)
              <p class="mb-1"><b>Vehículo:</b> {{ $conductor->vehiculo->placa }} ({{ $conductor->vehiculo->marca }} {{ $conductor->vehiculo->modelo }})</p>
            @endif
            @if(optional(optional($conductor->vehiculo)->dispositivo)->imei)
              <p class="mb-1"><b>Dispositivo:</b> {{ $conductor->vehiculo->dispositivo->imei }}</p>
            @endif

            <div class="mt-3">
              <a href="{{ route('admin.conductores.edit', $conductor->id) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Editar
              </a>
              <a href="{{ route('admin.conductores.index') }}" class="btn btn-secondary">
                Volver
              </a>
            </div>
          </div>
        </div>
      </x-adminlte-card>
    </div>

    {{-- Columna lateral con acciones de cuenta --}}
    <div class="col-md-4">
      <x-adminlte-card title="Acceso del chofer" theme="lightblue" icon="fas fa-key">
        @if($conductor->user)
          <p class="mb-2">
            <b>Usuario:</b> {{ $conductor->user->username ?? $conductor->user->email ?? '—' }}<br>
            <b>Email:</b> {{ $conductor->user->email ?? '—' }}
          </p>

          {{-- Reenviar enlace para definir/cambiar contraseña --}}
          <form method="POST" action="{{ route('admin.conductores.reset-pass', $conductor->id) }}" class="d-inline">
            @csrf
            <button class="btn btn-outline-primary btn-sm" type="submit">
              <i class="fas fa-envelope-open-text"></i> Reenviar enlace de acceso
            </button>
          </form>
        @else
          {{-- Crear cuenta para el chofer si no tiene --}}
          <form method="POST" action="{{ route('admin.conductores.crear-cuenta', $conductor->id) }}" class="d-inline">
            @csrf
            <div class="input-group input-group-sm" style="max-width:360px;">
              <input type="email" name="email" class="form-control" placeholder="Email del chofer (opcional)">
              <div class="input-group-append">
                <button class="btn btn-success" type="submit">
                  <i class="fas fa-user-plus"></i> Crear cuenta
                </button>
              </div>
            </div>
          </form>
        @endif
      </x-adminlte-card>
    </div>
  </div>

@stop

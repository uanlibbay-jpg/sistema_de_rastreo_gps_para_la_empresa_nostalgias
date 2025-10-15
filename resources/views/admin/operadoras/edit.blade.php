@extends('adminlte::page')

@section('content_header')
  <h1>Editar Operadora</h1>
  <hr>
@stop

@section('content')
<div class="card card-primary">
  <div class="card-header"><h3 class="card-title">Actualizar datos</h3></div>
  <div class="card-body">
    <form action="{{ route('admin.operadoras.update', $operadora->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="row">
        <div class="col-md-6">
          <label>Nombre *</label>
          <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $operadora->nombre) }}" required>
          @error('nombre')<small class="text-danger">{{ $message }}</small>@enderror
        </div>

        <div class="col-md-6">
          <label>Apellido</label>
          <input type="text" name="apellido" class="form-control" value="{{ old('apellido', $operadora->apellido) }}">
          @error('apellido')<small class="text-danger">{{ $message }}</small>@enderror
        </div>
      </div>

      <div class="row mt-2">
        <div class="col-md-4">
          <label>CI *</label>
          <input type="text" name="ci" class="form-control" value="{{ old('ci', $operadora->ci) }}" required>
          @error('ci')<small class="text-danger">{{ $message }}</small>@enderror
        </div>

        <div class="col-md-4">
          <label>Celular</label>
          <input type="text" name="celular" class="form-control" value="{{ old('celular', $operadora->celular) }}">
          @error('celular')<small class="text-danger">{{ $message }}</small>@enderror
        </div>

        <div class="col-md-4">
          <label>Fecha de ingreso *</label>
          <input type="date" name="fecha_ingreso" class="form-control" value="{{ old('fecha_ingreso', $operadora->fecha_ingreso) }}" required>
          @error('fecha_ingreso')<small class="text-danger">{{ $message }}</small>@enderror
        </div>
      </div>

      <div class="row mt-2">
        <div class="col-md-4">
          <label>Horario *</label>
          <select name="horario" class="form-control" required>
            @php $h = old('horario', $operadora->horario); @endphp
            <option value="mañana" {{ $h=='mañana'?'selected':'' }}>Mañana (06:00-14:00)</option>
            <option value="tarde"  {{ $h=='tarde'?'selected':'' }}>Tarde (14:00-22:00)</option>
            <option value="noche"  {{ $h=='noche'?'selected':'' }}>Noche (22:00-06:00)</option>
          </select>
          @error('horario')<small class="text-danger">{{ $message }}</small>@enderror
        </div>

        <div class="col-md-4">
          <label>Foto</label>
          <input type="file" name="foto" class="form-control" accept="image/*">
          @if($operadora->foto)
            <small>Actual: <img src="{{ asset('storage/'.$operadora->foto) }}" alt="" width="60"></small>
          @endif
          @error('foto')<small class="text-danger">{{ $message }}</small>@enderror
        </div>
      </div>

      <hr>
      <h5>Credenciales</h5>
      <div class="row">
        <div class="col-md-6">
          <label>Email *</label>
          <input type="email" name="email" class="form-control" value="{{ old('email', optional($operadora->user)->email) }}" required>
          @error('email')<small class="text-danger">{{ $message }}</small>@enderror
        </div>
        <div class="col-md-3">
          <label>Nueva contraseña (opcional)</label>
          <input type="password" name="password" class="form-control">
          @error('password')<small class="text-danger">{{ $message }}</small>@enderror
        </div>
        <div class="col-md-3">
          <label>Confirmar contraseña</label>
          <input type="password" name="password_confirmation" class="form-control">
        </div>
      </div>

      <div class="mt-3">
        <button class="btn btn-primary">Actualizar</button>
        <a href="{{ route('admin.operadoras.index') }}" class="btn btn-secondary">Cancelar</a>
      </div>
    </form>
  </div>
</div>
@stop

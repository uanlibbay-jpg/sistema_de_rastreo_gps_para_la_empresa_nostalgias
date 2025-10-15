@extends('adminlte::page')

@section('content_header')
  <h1>Nueva Operadora</h1>
  <hr>
@stop

@section('content')
<div class="card card-primary">
  <div class="card-header"><h3 class="card-title">Registrar Operadora</h3></div>
  <div class="card-body">
    <form action="{{ route('admin.operadoras.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="row">
        <div class="col-md-6">
          <label>Nombre *</label>
          <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
          @error('nombre')<small class="text-danger">{{ $message }}</small>@enderror
        </div>

        <div class="col-md-6">
          <label>Apellido</label>
          <input type="text" name="apellido" class="form-control" value="{{ old('apellido') }}">
          @error('apellido')<small class="text-danger">{{ $message }}</small>@enderror
        </div>
      </div>

      <div class="row mt-2">
        <div class="col-md-4">
          <label>CI *</label>
          <input type="text" name="ci" class="form-control" value="{{ old('ci') }}" required>
          @error('ci')<small class="text-danger">{{ $message }}</small>@enderror
        </div>

        <div class="col-md-4">
          <label>Celular</label>
          <input type="text" name="celular" class="form-control" value="{{ old('celular') }}">
          @error('celular')<small class="text-danger">{{ $message }}</small>@enderror
        </div>

        <div class="col-md-4">
          <label>Fecha de ingreso *</label>
          <input type="date" name="fecha_ingreso" class="form-control" value="{{ old('fecha_ingreso') }}" required>
          @error('fecha_ingreso')<small class="text-danger">{{ $message }}</small>@enderror
        </div>
      </div>

      <div class="row mt-2">
        <div class="col-md-4">
          <label>Horario *</label>
          <select name="horario" class="form-control" required>
            <option value="">-- Seleccionar --</option>
            <option value="mañana" {{ old('horario')=='mañana'?'selected':'' }}>Mañana (06:00-14:00)</option>
            <option value="tarde"  {{ old('horario')=='tarde'?'selected':'' }}>Tarde (14:00-22:00)</option>
            <option value="noche"  {{ old('horario')=='noche'?'selected':'' }}>Noche (22:00-06:00)</option>
          </select>
          @error('horario')<small class="text-danger">{{ $message }}</small>@enderror
        </div>

        <div class="col-md-4">
          <label>Foto</label>
          <input type="file" name="foto" class="form-control" accept="image/*">
          @error('foto')<small class="text-danger">{{ $message }}</small>@enderror
        </div>
      </div>

      <hr>
      <h5>Credenciales de acceso</h5>
      <div class="row">
        <div class="col-md-6">
          <label>Email *</label>
          <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
          @error('email')<small class="text-danger">{{ $message }}</small>@enderror
        </div>
        <div class="col-md-3">
          <label>Contraseña *</label>
          <input type="password" name="password" class="form-control" required>
          @error('password')<small class="text-danger">{{ $message }}</small>@enderror
        </div>
        <div class="col-md-3">
          <label>Confirmar contraseña *</label>
          <input type="password" name="password_confirmation" class="form-control" required>
        </div>
      </div>

      <div class="mt-3">
        <button class="btn btn-primary">Guardar</button>
        <a href="{{ route('admin.operadoras.index') }}" class="btn btn-secondary">Cancelar</a>
      </div>
    </form>
  </div>
</div>
@stop

@extends('adminlte::page')

@section('title', 'Registrar Conductor')

@section('content_header')
  <h1>Registrar Conductor</h1>
@stop

@section('content')

  {{-- Errores de validación (si los hay) --}}
  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('admin.conductores.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="row">
      {{-- Columna izquierda: datos del chofer --}}
      <div class="col-md-8">
        <x-adminlte-card title="Datos del chofer" theme="primary" icon="fas fa-id-card">
          <div class="row">
            <div class="col-md-6">
              <label>Nombre *</label>
              <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
              @error('nombre') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-6">
              <label>Apellido *</label>
              <input type="text" name="apellido" class="form-control" value="{{ old('apellido') }}" required>
              @error('apellido') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-4 mt-3">
              <label>CI *</label>
              <input type="text" name="ci" class="form-control" value="{{ old('ci') }}" required>
              @error('ci') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-4 mt-3">
              <label>Licencia</label>
              <input type="text" name="licencia" class="form-control" value="{{ old('licencia') }}">
              @error('licencia') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-4 mt-3">
              <label>Celular</label>
              <input type="text" name="celular" class="form-control" value="{{ old('celular') }}">
              @error('celular') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-4 mt-3">
              <label>Número de móvil</label>
              <input type="text" name="numero_movil" class="form-control" value="{{ old('numero_movil') }}">
              @error('numero_movil') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-8 mt-3">
              <label>Foto (jpg, png, webp, máx 2MB)</label>
              <input type="file" name="foto" id="foto" class="form-control"
                     accept=".jpg,.jpeg,.png,.webp" onchange="previewImage(event)">
              @error('foto') <small class="text-danger">{{ $message }}</small> @enderror>

              {{-- Vista previa de la imagen --}}
              <div class="mt-2">
                <img id="preview" src="#" alt="Vista previa"
                     class="img-thumbnail" style="max-width: 200px; display: none;">
              </div>
            </div>
          </div>
        </x-adminlte-card>
      </div>

      {{-- Columna derecha: cuenta de acceso --}}
      <div class="col-md-4">
        <x-adminlte-card title="Cuenta de acceso" theme="info" icon="fas fa-user-lock">
          <div class="form-group">
            <label>Cuenta (usuario)</label>
            <input type="text" name="user_username" class="form-control"
                   value="{{ old('user_username') }}" placeholder="Texto libre (alfanumérico)">
            <small class="text-muted">Texto libre para iniciar sesión (no tiene que ser correo).</small>
            @error('user_username') <small class="text-danger d-block">{{ $message }}</small> @enderror
          </div>

          <div class="form-group mt-2">
            <label>Contraseña</label>
            <input type="password" name="user_password" class="form-control" placeholder="Opcional">
            <small class="text-muted">
              Si la dejas vacía, podrás enviar más adelante un enlace de “Definir contraseña”.
            </small>
            @error('user_password') <small class="text-danger d-block">{{ $message }}</small> @enderror
          </div>
        </x-adminlte-card>

        <x-adminlte-card title="Acciones" theme="secondary" icon="fas fa-save">
          <button class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button>
          <a class="btn btn-secondary" href="{{ route('admin.conductores.index') }}">Cancelar</a>
        </x-adminlte-card>
      </div>
    </div>
  </form>
@stop

@section('js')
<script>
function previewImage(event) {
  const input = event.target;
  const preview = document.getElementById('preview');

  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = e => {
      preview.src = e.target.result;
      preview.style.display = 'block';
    };
    reader.readAsDataURL(input.files[0]);
  } else {
    preview.src = '#';
    preview.style.display = 'none';
  }
}
</script>
@stop

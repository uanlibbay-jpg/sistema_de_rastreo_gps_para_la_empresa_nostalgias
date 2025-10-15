@extends('adminlte::page')

@section('title','Editar chofer')

@section('content_header')
  <h1>Editar chofer</h1>
@stop

@section('content')

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('admin.conductores.update', $conductor->id) }}"
        method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="row">
      {{-- Izquierda: datos del chofer --}}
      <div class="col-md-8">
        <x-adminlte-card title="Datos del chofer" theme="warning" icon="fas fa-edit">
          <div class="row">
            <div class="col-md-6">
              <x-adminlte-input name="nombre" label="Nombre *"
                                value="{{ old('nombre', $conductor->nombre) }}" required/>
            </div>
            <div class="col-md-6">
              <x-adminlte-input name="apellido" label="Apellido *"
                                value="{{ old('apellido', $conductor->apellido) }}" required/>
            </div>
            <div class="col-md-4">
              <x-adminlte-input name="ci" label="CI *"
                                value="{{ old('ci', $conductor->ci) }}" required/>
            </div>
            <div class="col-md-4">
              <x-adminlte-input name="licencia" label="Licencia"
                                value="{{ old('licencia', $conductor->licencia) }}"/>
            </div>
            <div class="col-md-4">
              <x-adminlte-input name="celular" label="Celular"
                                value="{{ old('celular', $conductor->celular) }}"/>
            </div>
            <div class="col-md-4">
              <x-adminlte-input name="numero_movil" label="Número de móvil"
                                value="{{ old('numero_movil', $conductor->numero_movil) }}"/>
            </div>

            {{-- Foto + vista previa --}}
            <div class="col-md-8">
              <x-adminlte-input-file name="foto" label="Foto (opcional)"
                                     accept=".jpg,.jpeg,.png,.webp" id="foto" onchange="previewImage(event)"/>
              <div class="mt-2 d-flex align-items-center gap-3">
                {{-- Foto actual, si existe --}}
                @if ($conductor->foto)
                  <div>
                    <small class="text-muted d-block mb-1">Actual</small>
                    <img src="{{ asset('storage/'.$conductor->foto) }}"
                         class="img-thumbnail" style="max-width: 200px;">
                  </div>
                @endif

                {{-- Vista previa de nueva selección --}}
                <div>
                  <small class="text-muted d-block mb-1">Nueva (sin guardar)</small>
                  <img id="preview" src="#" alt="Vista previa"
                       class="img-thumbnail" style="max-width: 200px; display: none;">
                </div>
              </div>
            </div>

          </div>
        </x-adminlte-card>
      </div>

      {{-- Derecha: cuenta de acceso --}}
      <div class="col-md-4">
        <x-adminlte-card title="Cuenta de acceso (opcional)" theme="lightblue" icon="fas fa-key">
          <div class="form-group">
            <label>Cuenta (usuario)</label>
            <input type="text" name="user_username" class="form-control"
                   value="{{ old('user_username', optional($conductor->user)->username) }}"
                   placeholder="Texto libre (alfanumérico)">
            @error('user_username') <small class="text-danger d-block">{{ $message }}</small> @enderror
          </div>

          <div class="form-group">
            <label>Nueva contraseña</label>
            <input type="password" name="user_password" class="form-control" placeholder="Opcional">
            <small class="text-muted">Déjalo vacío si no deseas cambiarla.</small>
            @error('user_password') <small class="text-danger d-block">{{ $message }}</small> @enderror
          </div>
        </x-adminlte-card>

        <x-adminlte-card title="Acciones" theme="secondary" icon="fas fa-save">
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Guardar cambios
          </button>
          <a href="{{ route('admin.conductores.index') }}" class="btn btn-secondary">
            Cancelar
          </a>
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

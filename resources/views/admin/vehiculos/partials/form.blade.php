@csrf
<div class="row">
  <div class="col-md-4">
    <div class="form-group">
      <label>Nº Móvil</label>
      <input type="text" name="numero_movil" class="form-control"
             value="{{ old('numero_movil', $vehiculo->numero_movil ?? '') }}" required>
      @error('numero_movil') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
  </div>

  <div class="col-md-4">
    <div class="form-group">
      <label>Placa</label>
      <input type="text" name="placa" class="form-control"
             value="{{ old('placa', $vehiculo->placa ?? '') }}" required>
      @error('placa') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
  </div>

  <div class="col-md-4">
    <div class="form-group">
      <label>Conductor (por Nº móvil)</label>
      <select name="conductor_id" class="form-control">
        <option value="">-- Sin asignar --</option>
        @foreach($conductores as $c)
          <option value="{{ $c->id }}"
            {{ (string)old('conductor_id', $vehiculo->conductor_id ?? '') === (string)$c->id ? 'selected' : '' }}>
            Móvil {{ $c->numero_movil }} — {{ $c->nombre }} {{ $c->apellido }}
          </option>
        @endforeach
      </select>
      @error('conductor_id') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-4">
    <div class="form-group">
      <label>Marca</label>
      <input type="text" name="marca" class="form-control"
             value="{{ old('marca', $vehiculo->marca ?? '') }}" required>
      @error('marca') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
  </div>
  <div class="col-md-4">
    <div class="form-group">
      <label>Modelo</label>
      <input type="text" name="modelo" class="form-control"
             value="{{ old('modelo', $vehiculo->modelo ?? '') }}" required>
      @error('modelo') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
  </div>
  <div class="col-md-4">
    <div class="form-group">
      <label>Tipo</label>
      <input type="text" name="tipo" class="form-control"
             value="{{ old('tipo', $vehiculo->tipo ?? '') }}" required>
      @error('tipo') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-4">
    <div class="form-group">
      <label>Color</label>
      <input type="text" name="color" class="form-control"
             value="{{ old('color', $vehiculo->color ?? '') }}" required>
      @error('color') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
  </div>

  <div class="col-md-8">
    <div class="form-group">
      <label>Foto del vehículo {{ isset($vehiculo->id) ? '(opcional)' : '*(obligatoria)' }}</label>
      <input id="fotoInput" type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png,.webp" {{ isset($vehiculo->id) ? '' : 'required' }}>
      @error('foto') <small class="text-danger">{{ $message }}</small> @enderror>

      <div class="mt-2">
        <img id="fotoPreview"
             src="{{ old('foto') ? '' : ($vehiculo->foto_url ?? asset('images/vehiculo-placeholder.png')) }}"
             alt="Vista previa"
             style="max-height:140px; border:1px solid #ddd; padding:2px; border-radius:6px;">
      </div>
      <small class="text-muted">Formatos: jpg, jpeg, png, webp. Máx: 4MB.</small>
    </div>
  </div>
</div>

{{-- Previsualización inmediata --}}
<script>
  (function () {
    const input = document.getElementById('fotoInput');
    const img   = document.getElementById('fotoPreview');
    if (!input || !img) return;
    input.addEventListener('change', function (e) {
      const [file] = e.target.files || [];
      if (file) {
        const reader = new FileReader();
        reader.onload = ev => { img.src = ev.target.result; };
        reader.readAsDataURL(file);
      }
    });
  })();
</script>

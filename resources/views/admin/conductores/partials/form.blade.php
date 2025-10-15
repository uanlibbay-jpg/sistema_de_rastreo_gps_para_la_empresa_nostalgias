<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nombre <span class="text-danger">*</span></label>
        <input type="text" name="nombre" class="form-control"
               value="{{ old('nombre', $conductor->nombre ?? '') }}" required>
        @error('nombre') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Apellido <span class="text-danger">*</span></label>
        <input type="text" name="apellido" class="form-control"
               value="{{ old('apellido', $conductor->apellido ?? '') }}" required>
        @error('apellido') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">CI <span class="text-danger">*</span></label>
        <input type="text" name="ci" class="form-control"
               value="{{ old('ci', $conductor->ci ?? '') }}" required>
        @error('ci') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Licencia</label>
        <input type="text" name="licencia" class="form-control"
               value="{{ old('licencia', $conductor->licencia ?? '') }}">
        @error('licencia') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Celular</label>
        <input type="text" name="celular" class="form-control"
               value="{{ old('celular', $conductor->celular ?? '') }}">
        @error('celular') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Número de móvil</label>
        <input type="text" name="numero_movil" class="form-control"
               value="{{ old('numero_movil', $conductor->numero_movil ?? '') }}">
        @error('numero_movil') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-8">
        <label class="form-label">Foto del conductor</label>
        <input type="file" name="foto" accept="image/*" class="form-control">
        @error('foto') <small class="text-danger">{{ $message }}</small> @enderror>

        @if(!empty($conductor?->foto_url))
            <div class="mt-2">
                <img src="{{ $conductor->foto_url }}" alt="Foto" class="img-thumbnail" style="max-height:120px;object-fit:cover;">
            </div>
        @endif
    </div>
</div>

<hr class="my-4">
<button type="submit" class="btn btn-primary">
    <i class="fas fa-save"></i> {{ $btn ?? 'Guardar' }}
</button>
<a href="{{ route('admin.conductores.index') }}" class="btn btn-secondary">Cancelar</a>

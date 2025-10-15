@php
    // $operadora (puede no existir en create)
    $isEdit = isset($operadora);
@endphp

<div class="row">
    <div class="col-md-6">
        <label>Nombre *</label>
        <input type="text" name="nombre" class="form-control" required
               value="{{ old('nombre', $operadora->nombre ?? '') }}">
        @error('nombre') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-6">
        <label>Apellido</label>
        <input type="text" name="apellido" class="form-control"
               value="{{ old('apellido', $operadora->apellido ?? '') }}">
        @error('apellido') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-6 mt-2">
        <label>CI *</label>
        <input type="text" name="ci" class="form-control" required
               value="{{ old('ci', $operadora->ci ?? '') }}">
        @error('ci') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-6 mt-2">
        <label>Celular</label>
        <input type="text" name="celular" class="form-control"
               value="{{ old('celular', $operadora->celular ?? '') }}">
        @error('celular') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-6 mt-2">
        <label>Fecha de ingreso *</label>
        <input type="date" name="fecha_ingreso" class="form-control" required
               value="{{ old('fecha_ingreso', isset($operadora)?$operadora->fecha_ingreso: date('Y-m-d')) }}">
        @error('fecha_ingreso') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-6 mt-2">
        <label>Turno</label>
        <select name="turno_id" class="form-control">
            <option value="">— Seleccione —</option>
            @foreach($turnos as $t)
                <option value="{{ $t->id }}"
                    {{ (string)old('turno_id', $operadora->turno_id ?? '') === (string)$t->id ? 'selected' : '' }}>
                    {{ $t->nombre }}
                </option>
            @endforeach
        </select>
        @error('turno_id') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-6 mt-2">
        <label>Horario de trabajo *</label>
        <select name="horario_trabajo" class="form-control" required>
            <option value="">— Seleccione —</option>
            @foreach($horarios as $val => $txt)
                <option value="{{ $val }}"
                    {{ old('horario_trabajo', $operadora->horario_trabajo ?? '') === $val ? 'selected' : '' }}>
                    {{ $txt }}
                </option>
            @endforeach
        </select>
        @error('horario_trabajo') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-6 mt-2">
        <label>Foto</label>
        <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png,.webp">
        @error('foto') <small class="text-danger">{{ $message }}</small> @enderror

        @if($isEdit && $operadora->foto)
            <div class="mt-2">
                <img src="{{ asset('storage/'.$operadora->foto) }}" style="height:80px;border-radius:8px;">
            </div>
        @endif
    </div>
</div>

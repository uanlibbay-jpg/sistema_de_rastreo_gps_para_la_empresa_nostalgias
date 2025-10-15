<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label>IMEI <b class="text-danger">*</b></label>
            <input type="text" name="imei" class="form-control" value="{{ old('imei', $dispositivo->imei ?? '') }}" required>
            @error('imei') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
    </div>

    <div class="col-md-4">
        <div class="form-group">
            <label>Número de Serie</label>
            <input type="text" name="numero_serie" class="form-control" value="{{ old('numero_serie', $dispositivo->numero_serie ?? '') }}">
            @error('numero_serie') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
    </div>

    <div class="col-md-4">
        <div class="form-group">
            <label>Tipo <b class="text-danger">*</b></label>
            <input type="text" name="tipo" class="form-control" value="{{ old('tipo', $dispositivo->tipo ?? 'GPS') }}" required>
            @error('tipo') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
    </div>

    <div class="col-md-4">
        <div class="form-group">
            <label>Estado <b class="text-danger">*</b></label>
            <select name="estado" class="form-control" required>
                @php $estado = old('estado', $dispositivo->estado ?? 'activo'); @endphp
                <option value="activo" {{ $estado=='activo' ? 'selected':'' }}>Activo</option>
                <option value="inactivo" {{ $estado=='inactivo' ? 'selected':'' }}>Inactivo</option>
                <option value="mantenimiento" {{ $estado=='mantenimiento' ? 'selected':'' }}>Mantenimiento</option>
            </select>
            @error('estado') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
    </div>

    <div class="col-md-4">
        <div class="form-group">
            <label>Asignado el</label>
            <input type="datetime-local" name="asignado_at" class="form-control"
                value="{{ old('asignado_at', isset($dispositivo->asignado_at) ? $dispositivo->asignado_at->format('Y-m-d\TH:i') : '') }}">
            @error('asignado_at') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
    </div>

    <div class="col-md-4">
        <div class="form-group">
            <label>Vehículo (opcional)</label>
            <select name="vehiculo_id" class="form-control">
                <option value="">— Sin asignar —</option>
                @foreach($vehiculos as $v)
                    @php
                        $selected = old('vehiculo_id', $dispositivo->vehiculo_id ?? null) == $v->id ? 'selected' : '';
                        $chofer = $v->conductor ? " / Móvil {$v->conductor->numero_movil}" : '';
                    @endphp
                    <option value="{{ $v->id }}" {{ $selected }}>
                        {{ $v->placa }}{{ $chofer }}
                    </option>
                @endforeach
            </select>
            @error('vehiculo_id') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
    </div>

    <div class="col-12">
        <div class="form-group">
            <label>Descripción / Notas</label>
            <textarea name="descripcion" class="form-control" rows="3">{{ old('descripcion', $dispositivo->descripcion ?? '') }}</textarea>
            @error('descripcion') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
    </div>
</div>

@extends('adminlte::page')

@section('title', 'Móviles')

@section('content_header')
    <h1>Móviles</h1>
@stop

@section('content')
<div class="row">

    <div class="col-md-3 col-sm-6 col-12">
        <a href="{{ route('admin.conductores.index') }}" class="text-dark" style="text-decoration:none;">
            <div class="info-box">
                <span class="info-box-icon bg-primary"><i class="fas fa-id-card"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Conductores</span>
                    <span class="info-box-number">{{ $total_conductores }}</span>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-3 col-sm-6 col-12">
        <a href="{{ route('admin.vehiculos.index') }}" class="text-dark" style="text-decoration:none;">
            <div class="info-box">
                <span class="info-box-icon bg-success"><i class="fas fa-taxi"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Vehículos</span>
                    <span class="info-box-number">{{ $total_vehiculos }}</span>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-3 col-sm-6 col-12">
        <a href="{{ route('admin.dispositivos.index') }}" class="text-dark" style="text-decoration:none;">
            <div class="info-box">
                <span class="info-box-icon bg-warning"><i class="fas fa-microchip"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Dispositivos</span>
                    <span class="info-box-number">{{ $total_dispositivos }}</span>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-3 col-sm-6 col-12">
        <a href="{{ route('admin.operadoras.index') }}" class="text-dark" style="text-decoration:none;">
            <div class="info-box">
                <span class="info-box-icon bg-info"><i class="fas fa-headset"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Operadoras</span>
                    <span class="info-box-number">{{ $total_operadoras }}</span>
                </div>
            </div>
        </a>
    </div>

</div>
@stop

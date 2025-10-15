@extends('adminlte::page')

@section('title', 'Panel de Conductor')
@section('layout_topnav', true)   {{-- SIN SIDEBAR --}}
@section('content_header')
    <h1>Panel del Conductor</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">Mi ubicación</div>
                <div class="card-body">
                    <div id="map" style="height: 420px;"></div>
                    <small class="text-muted">Aquí mostraremos tu posición actual (próximamente)</small>
                </div>
            </div>
        </div>
        <div class="col-md-5">
            <div class="card mb-3">
                <div class="card-header">Mis datos</div>
                <div class="card-body">
                    <p><b>Nombre:</b> {{ Auth::user()->name }}</p>
                    <p><b>Email:</b> {{ Auth::user()->email }}</p>
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-header">Vehículo asignado</div>
                <div class="card-body">
                    <p class="text-muted">Pendiente de enlazar con tu tabla de vehículos.</p>
                </div>
            </div>
            <div class="card">
                <div class="card-header">Dispositivo GPS</div>
                <div class="card-body">
                    <p class="text-muted">Pendiente de enlazar con tu tabla de dispositivos.</p>
                </div>
            </div>
        </div>
    </div>
@stop

@extends('adminlte::page')

@section('title', 'Panel de Operadora')
@section('layout_topnav', true)   {{-- SIN SIDEBAR --}}
@section('content_header')
    <h1>Panel de Operadora</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-header">Mapa de móviles</div>
                <div class="card-body">
                    <div id="map" style="height: 480px;"></div>
                    <small class="text-muted">Aquí verás todos los móviles (marcadores). Próximamente.</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-header">Conductores</div>
                <div class="card-body">
                    <p class="text-muted">Listado rápido / buscador (pendiente).</p>
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-header">Vehículos</div>
                <div class="card-body">
                    <p class="text-muted">Listado rápido / buscador (pendiente).</p>
                </div>
            </div>
            <div class="card">
                <div class="card-header">Dispositivos GPS</div>
                <div class="card-body">
                    <p class="text-muted">Listado rápido / buscador (pendiente).</p>
                </div>
            </div>
        </div>
    </div>
@stop

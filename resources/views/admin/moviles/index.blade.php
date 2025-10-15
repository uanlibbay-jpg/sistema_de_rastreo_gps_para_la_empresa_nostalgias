{{-- resources/views/admin/moviles/index.blade.php --}}
@extends('adminlte::page')

@section('title','Móviles')

@section('content_header')
  <h1>Resumen de Móviles</h1>
  <hr>
@stop

@section('content')
<style>
  .movil-card {
    border: 0;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 4px 14px rgba(0,0,0,.08);
    transition: transform .08s ease-in-out;
  }
  .movil-card:hover { transform: translateY(-2px); }

  .movil-card__header {
    position: relative;
    background: #0f2537; /* franja oscura */
    height: 96px;
  }
  .movil-badge {
    position: absolute;
    left: 14px;
    top: 14px;
    background: #eef2f7;
    color: #111827;
    border-radius: 999px;
    padding: 6px 12px;
    font-weight: 800;
    font-size: 14px;
    letter-spacing: .5px;
  }
  .vehiculo-thumb {
    position: absolute;
    right: 14px;
    top: 14px;
    width: 170px;
    height: 78px;
    object-fit: cover;
    border-radius: 10px;
    background: #e5e7eb;
  }
  .vehiculo-thumb__ph {
    position: absolute;
    right: 14px;
    top: 14px;
    width: 170px;
    height: 78px;
    border-radius: 10px;
    background: #e5e7eb;
    display:flex;align-items:center;justify-content:center;
    color:#6b7280;font-size:12px;
  }
  .chofer-avatar {
    width: 64px; height: 64px;
    border-radius: 999px;
    object-fit: cover;
    border: 3px solid #fff;
    box-shadow: 0 2px 8px rgba(0,0,0,.12);
    margin-top: -32px; /* se superpone sobre el body */
  }
</style>

<div class="row">
  @forelse($choferes as $c)
    @php
      $v = $c->vehiculo;
      $vehFoto = $v?->foto ? asset('storage/'.$v->foto) : null;
      $choferFoto = $c->foto ? asset('storage/'.$c->foto) : null;
      $avatarFallback = 'https://ui-avatars.com/api/?name='.urlencode($c->nombre.' '.$c->apellido).'&background=0D8ABC&color=fff';
    @endphp

    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 mb-4">
      <a href="{{ route('admin.moviles.show', $c) }}" style="text-decoration:none; color:inherit;">
        <div class="card movil-card">

          {{-- Header gris + badge Nº móvil + foto vehículo --}}
          <div class="movil-card__header">
            <span class="movil-badge">MÓVIL {{ $c->numero_movil ?: '—' }}</span>

            @if($vehFoto)
              <img src="{{ $vehFoto }}" alt="Vehículo" class="vehiculo-thumb">
            @else
              <div class="vehiculo-thumb__ph"><small>Vehículo</small></div>
            @endif
          </div>

          {{-- Body --}}
          <div class="card-body">
            <img
              src="{{ $choferFoto ?: $avatarFallback }}"
              class="chofer-avatar" alt="Chofer">

            <div class="mt-2">
              <div class="h5 mb-1" style="font-weight:800;">
                {{ $c->nombre }} {{ $c->apellido }}
              </div>

              <div class="text-muted small mb-1">
                CI: {{ $c->ci ?? '—' }} · Móvil: {{ $c->numero_movil ?? '—' }}
              </div>

              @if($v)
                <div class="small">
                  Placa <b>{{ $v->placa }}</b>
                  · {{ $v->marca }} {{ $v->modelo }}
                  @if($v->dispositivo)
                    · IMEI <b>{{ $v->dispositivo->imei }}</b>
                  @endif
                </div>
              @else
                <span class="badge badge-secondary mt-1">Sin vehículo</span>
              @endif
            </div>
          </div>
        </div>
      </a>
    </div>
  @empty
    <div class="col-12">
      <div class="alert alert-warning mb-0">Aún no registraste choferes.</div>
    </div>
  @endforelse
</div>
@stop

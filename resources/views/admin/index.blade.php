@extends('adminlte::page')

@section('title','Panel')

@section('content_header')
  <h1>Panel principal</h1>
  <hr>
@stop

@section('content')
<div class="row">

  <div class="col-md-6">
    <a href="{{ route('admin.moviles') }}" class="btn btn-primary btn-lg btn-block" style="height:120px; display:flex; align-items:center; justify-content:center; gap:12px;">
      <i class="fas fa-taxi"></i>
      <span style="font-size:26px; font-weight:700;">MÓVILES</span>
    </a>
  </div>

  <div class="col-md-6">
    <a href="{{ route('admin.localizacion') }}" class="btn btn-success btn-lg btn-block" style="height:120px; display:flex; align-items:center; justify-content:center; gap:12px;">
      <i class="fas fa-map-marked-alt"></i>
      <span style="font-size:26px; font-weight:700;">LOCALIZACIÓN EN TIEMPO REAL</span>
    </a>
  </div>

</div>
@stop

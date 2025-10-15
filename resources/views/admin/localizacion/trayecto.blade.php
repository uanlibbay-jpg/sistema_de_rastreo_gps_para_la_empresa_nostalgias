@extends('layouts.app')

@section('content')
<div class="container-fluid pt-2">
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
    <h5 class="mb-0">Trazo del dispositivo #{{ $disp->id }} @if($disp->imei) (IMEI {{ $disp->imei }}) @endif</h5>

    <form id="rangeForm" class="d-flex align-items-center gap-2">
      <label class="small text-muted">Desde</label>
      <input type="datetime-local" class="form-control form-control-sm" name="from" value="{{ $from }}" style="min-width: 230px;">
      <label class="small text-muted">Hasta</label>
      <input type="datetime-local" class="form-control form-control-sm" name="to" value="{{ $to }}" style="min-width: 230px;">

      <button type="submit" class="btn btn-sm btn-primary">Aplicar</button>
      <a id="csvBtn" href="#" class="btn btn-sm btn-outline-secondary">CSV</a>
      <a href="{{ route('admin.localizacion') }}" class="btn btn-sm btn-outline-dark">Volver</a>
    </form>
  </div>

  <div class="row g-3">
    <div class="col-lg-9">
      <div id="map" style="width:100%; height:72vh; border-radius:12px;"></div>
    </div>
    <div class="col-lg-3">
      <div class="card shadow-sm">
        <div class="card-body">
          <h6 class="card-title mb-3">Estadísticas</h6>
          <div class="d-flex justify-content-between"><span>Puntos:</span><b id="statPoints">0</b></div>
          <div class="d-flex justify-content-between"><span>Distancia:</span><b id="statDist">0.00 km</b></div>
          <div class="d-flex justify-content-between"><span>Vel. máx:</span><b id="statVmax">0 km/h</b></div>
          <div class="d-flex justify-content-between"><span>Vel. prom.:</span><b id="statVavg">0 km/h</b></div>
          <div class="d-flex justify-content-between"><span>Desde:</span><b id="statFrom">—</b></div>
          <div class="d-flex justify-content-between"><span>Hasta:</span><b id="statTo">—</b></div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  const DISP_ID  = {{ $disp->id }};
  const DATA_URL = @json(route('admin.gps.trayecto.disp.data', ['id' => $disp->id]));
  const CSV_URL  = @json(route('admin.gps.trayecto.disp.csv',  ['id' => $disp->id]));

  let map, poly, startMarker, endMarker;

  function initMap() {
    map = new google.maps.Map(document.getElementById("map"), {
      center: {lat: -17.3935, lng: -66.157}, zoom: 13,
      mapTypeId: "roadmap", streetViewControl: false, fullscreenControl: true,
    });
    poly = new google.maps.Polyline({
      path: [], geodesic: true, strokeColor: '#1976D2', strokeOpacity: 0.9, strokeWeight: 3,
    });

    poly.setMap(map);
    loadData(); // primera carga
    hookForm();
  }

  function hookForm() {
    const form = document.getElementById('rangeForm');
    form.addEventListener('submit', (e)=>{
      e.preventDefault();
      loadData();
    });
    // CSV
    const csvBtn = document.getElementById('csvBtn');
    csvBtn.addEventListener('click', (e)=>{
      e.preventDefault();
      const qs = new URLSearchParams(new FormData(form)).toString();
      window.location.href = CSV_URL + '?' + qs;
    });
  }

  async function loadData() {
    const form = document.getElementById('rangeForm');
    const qs   = new URLSearchParams(new FormData(form)).toString();
    const url  = DATA_URL + '?' + qs;

    const res  = await fetch(url);
    const json = await res.json();

    const pts = (json.points || []).map(p => ({lat: Number(p.lat), lng: Number(p.lng), v: Number(p.v||0), t: p.srv||p.gps}));
    drawTrack(pts);

    // Estadísticas
    document.getElementById('statPoints').innerText = pts.length;
    const distKm = totalDistanceKm(pts);
    document.getElementById('statDist').innerText   = distKm.toFixed(2) + ' km';
    document.getElementById('statVmax').innerText   = maxSpeed(pts).toFixed(0) + ' km/h';
    document.getElementById('statVavg').innerText   = avgSpeed(pts).toFixed(0) + ' km/h';
    document.getElementById('statFrom').innerText   = fmt(form.from.value);
    document.getElementById('statTo').innerText     = fmt(form.to.value);
  }

  function drawTrack(pts) {
    poly.setPath([]);

    if (startMarker) startMarker.setMap(null);
    if (endMarker)   endMarker.setMap(null);

    if (pts.length === 0) return;

    const path = pts.map(p => ({lat: p.lat, lng: p.lng}));
    poly.setPath(path);

    // Start/End markers
    startMarker = new google.maps.Marker({
      position: path[0], map, label: 'S', title: 'Inicio',
      icon: { path: google.maps.SymbolPath.CIRCLE, scale: 6, fillColor: '#43A047', fillOpacity: 1, strokeColor: '#2E7D32', strokeWeight: 2 }
    });
    endMarker = new google.maps.Marker({
      position: path[path.length-1], map, label: 'F', title: 'Fin',
      icon: { path: google.maps.SymbolPath.CIRCLE, scale: 6, fillColor: '#E53935', fillOpacity: 1, strokeColor: '#C62828', strokeWeight: 2 }
    });

    // Fit bounds
    const bounds = new google.maps.LatLngBounds();
    path.forEach(p => bounds.extend(p));
    map.fitBounds(bounds);
  }

  // Utilidades
  function fmt(ts){ try { return new Date(ts).toLocaleString(); } catch { return ts||'—'; } }

  function haversineKm(a,b){
    const R=6371, toRad = x=>x*Math.PI/180;
    const dLat = toRad(b.lat-a.lat), dLng = toRad(b.lng-a.lng);
    const s1 = Math.sin(dLat/2)**2 + Math.cos(toRad(a.lat))*Math.cos(toRad(b.lat))*Math.sin(dLng/2)**2;
    return 2*R*Math.asin(Math.sqrt(s1));
  }
  function totalDistanceKm(pts){
    let km=0; for (let i=1;i<pts.length;i++) km += haversineKm(pts[i-1], pts[i]); return km;
  }
  function maxSpeed(pts){ return pts.reduce((m,p)=>Math.max(m, Number(p.v||0)), 0); }
  function avgSpeed(pts){
    if (!pts.length) return 0;
    const sum = pts.reduce((s,p)=> s + Number(p.v||0), 0);
    return sum / pts.length;
  }
</script>

<script async defer
  src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&callback=initMap">
</script>
@endsection

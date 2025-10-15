@extends('layouts.app')

@section('content')
<div class="container-fluid pt-2" style="position:relative">
  <div class="d-flex align-items-center justify-content-between mb-2">
    <h5 class="mb-0">Localización en tiempo real</h5>
    <div class="small text-muted">
      Última actualización: <span id="lastRefresh">—</span>
    </div>
  </div>

  <div id="map" style="width:100%; height:72vh; border-radius:12px; background:#f6f7fb"></div>

  <div id="legend" class="card shadow-sm p-2"
       style="position:absolute; right:28px; top:150px; width:230px; z-index:2">
    <div class="fw-bold mb-1">Estado</div>
    <div class="d-flex align-items-center gap-2 mb-1">
      <span style="width:10px;height:10px;background:#22c55e;border-radius:50%"></span> MOVIENDO
    </div>
    <div class="d-flex align-items-center gap-2 mb-1">
      <span style="width:10px;height:10px;background:#f59e0b;border-radius:50%"></span> DETENIDO
    </div>
    <div class="d-flex align-items-center gap-2 mb-2">
      <span style="width:10px;height:10px;background:#9ca3af;border-radius:50%"></span> OFFLINE
    </div>
    <button id="btnShowAll" class="btn btn-sm btn-outline-secondary w-100">Ver todos</button>
  </div>
</div>
<span id="lastUpdate" class="d-none">—</span>
@endsection

@push('scripts')
<script>
const FEED_INIT = "{{ route('admin.gps.ultimas') }}";
const SSE_URL   = "{{ route('admin.stream.ubicaciones') }}";

let map, info, markers = {};
let followId = null, filterBy = null;

function fmt(ts){ if(!ts) return '-'; try{return new Date(ts).toLocaleString();}catch(e){return ts;} }
function minutesAgo(ts){ if(!ts) return 9999; return (Date.now()-new Date(ts).getTime())/60000; }
function statusFromRow(r){
  const v = Number(r.velocidad_kmh || r.velocidad || 0);
  const mins = Math.min(minutesAgo(r.recibido_at), minutesAgo(r.fecha_gps));
  if (mins > 10) return 'off';
  if (v >= 5)    return 'mov';
  return 'stop';
}
function colorForStatus(st){ return st==='mov' ? '#22c55e' : (st==='stop' ? '#f59e0b' : '#9ca3af'); }

function initMap() {
  map = new google.maps.Map(document.getElementById("map"), {
    center: { lat: -17.3935, lng: -66.1570 }, zoom: 12,
    mapTypeId: "roadmap", streetViewControl: false, fullscreenControl: true,
  });
  info = new google.maps.InfoWindow();
  document.getElementById('btnShowAll').addEventListener('click', () => {
    filterBy = null; for (const id in markers) { markers[id].setMap(map); }
  });
  loadInitial().then(startSSE);
}

async function loadInitial(){
  try{
    const res  = await fetch(FEED_INIT, {cache:'no-store'});
    const rows = await res.json();
    const bounds = new google.maps.LatLngBounds();
    let placed = 0;
    rows.forEach(r => {
      if (!r.lat || !r.lng) return;
      upsertMarker(r);
      bounds.extend({lat:+r.lat, lng:+r.lng}); placed++;
    });
    if (placed>0) map.fitBounds(bounds);
    document.getElementById('lastRefresh').textContent = new Date().toLocaleString();
  }catch(e){ console.error('loadInitial error', e); }
}

function startSSE(){
  const es = new EventSource(SSE_URL);
  es.addEventListener('positions', (ev) => {
    const rows = JSON.parse(ev.data || '[]');
    rows.forEach(r => upsertMarker(r));
    document.getElementById('lastRefresh').textContent = new Date().toLocaleString();
    if (followId && markers[followId]) map.panTo(markers[followId].getPosition());
  });
  es.onerror = () => { console.warn('SSE error, reintentará automáticamente'); };
}

function upsertMarker(r){
  const id  = r.dispositivo_id || r.id;
  const pos = {lat: parseFloat(r.lat), lng: parseFloat(r.lng)};
  const st  = statusFromRow(r);
  const col = colorForStatus(st);

  const title = [
    `Conductor: ${r.conductor || '—'}`,
    `Vehículo: ${r.placa || '—'}`,
    `IMEI: ${r.imei || '—'}   Disp: ${r.dispositivo_id || '—'}`,
    `Estado: ${st==='mov'?'MOVIENDO':st==='stop'?'DETENIDO':'OFFLINE'}`,
    `GPS: ${fmt(r.fecha_gps)}`,
    `Servidor: ${fmt(r.recibido_at)}`,
    `Velocidad: ${r.velocidad_kmh || 0} km/h   Rumbo: ${r.rumbo || 0}°`,
  ].join('\n');

  const html = `
    <div>
      <div>Conductor: <b>${r.conductor || '—'}</b></div>
      <div>Vehículo: <b>${r.placa || '—'}</b></div>
      <div>IMEI: <b>${r.imei || '—'}</b> &nbsp; Disp: <b>${r.dispositivo_id || '—'}</b></div>
      <div>Estado: <b>${st==='mov'?'MOVIENDO':st==='stop'?'DETENIDO':'OFFLINE'}</b></div>
      <div>GPS: ${fmt(r.fecha_gps)}</div>
      <div>Servidor: ${fmt(r.recibido_at)}</div>
      <div>Velocidad: ${r.velocidad_kmh || 0} km/h &nbsp; Rumbo: ${r.rumbo || 0}°</div>
      <div class="mt-2">
        <button class="btn btn-sm btn-primary" onclick="follow(${id})">Siguiendo</button>
        <a class="btn btn-sm btn-outline-secondary" href="{{ url('admin/gps/trayecto/disp') }}/${id}">Ver trazo</a>
      </div>
    </div>
  `;

  if (!markers[id]) {
    const m = new google.maps.Marker({
      position: pos, map, title,
      icon: { path: google.maps.SymbolPath.FORWARD_CLOSED_ARROW, scale: 5, strokeWeight: 2, strokeColor: col }
    });
    m.addListener("click", () => { info.setContent(html); info.open(map, m); });
    markers[id] = m;
  } else {
    markers[id].setPosition(pos);
    const ic = markers[id].getIcon(); ic.strokeColor = col; markers[id].setIcon(ic);
    markers[id].setTitle(title);
  }

  // filtro visual si aplica
  if (filterBy && ((filterBy==='mov' && st!=='mov') || (filterBy==='stop' && st!=='stop') || (filterBy==='off' && st!=='off'))) {
    markers[id].setMap(null);
  } else {
    markers[id].setMap(map);
  }
}

function follow(id){ followId = id; if (markers[id]) map.panTo(markers[id].getPosition()); }
</script>

<script async defer
  src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&loading=async&callback=initMap">
</script>

@endpush

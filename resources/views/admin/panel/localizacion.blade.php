@extends('adminlte::page')

@section('title', 'Localización en tiempo real')

@section('content_header')
    <h1>Localización en tiempo real</h1>
@stop

@section('content')
    <div id="map" style="width:100%; height:70vh; border-radius: .5rem; border:1px solid #e0e0e0;"></div>
@stop

@push('css')
    {{-- Leaflet CSS --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
@endpush

@push('js')
    {{-- Leaflet JS --}}
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        // Datos del back
        const center = @json($center);
        const devices = @json($dispositivos);

        // Inicializar mapa
        const map = L.map('map').setView([center.lat, center.lng], center.zoom);

        // Capa base (OpenStreetMap)
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        // Marcadores
        const markers = [];
        devices.forEach(d => {
            if (!d.lat || !d.lng) return;

            const marker = L.marker([d.lat, d.lng]).addTo(map);
            const nombre = d.imei ?? '(sin IMEI)';
            const serie  = d.numero_serie ?? '';
            const tipo   = d.tipo ?? '';
            const estado = d.estado ?? '';
            const fixAt  = d.last_fix_at ?? '';

            marker.bindPopup(`
                <b>IMEI:</b> ${nombre}<br>
                <b>Serie:</b> ${serie}<br>
                <b>Tipo:</b> ${tipo}<br>
                <b>Estado:</b> ${estado}<br>
                <b>Último fix:</b> ${fixAt}
            `);

            markers.push(marker);
        });

        // Si hay marcadores, ajustar el zoom a su extensión
        if (markers.length > 0) {
            const group = L.featureGroup(markers);
            map.fitBounds(group.getBounds().pad(0.2));
        }
    </script>
@endpush

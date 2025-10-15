<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Sistema de Rastreo - Nostalgias</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">

<style>
  :root{
    --bg1:#0B2537; --bg2:#091A28; --bg3:#0E141B;
    --accent:#008C72; --accent-hover:#006E5A;
    --title:#ffffff; --muted:#cfd6e1;
    --card-fg:#ffffff; --card-muted:#c7d0db;
    --container:1200px; --radius:18px;
    --shadow-md:0 12px 28px rgba(0,0,0,.28);
  }

  *{box-sizing:border-box}
  html,body{height:100%}
  body{
    margin:0; color:var(--title);
    font-family:"Poppins",system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,"Helvetica Neue",Arial,"Noto Sans",sans-serif;
    background:
      radial-gradient(1400px 1000px at 12% 30%, rgba(0,0,0,.35) 0%, rgba(0,0,0,.15) 45%, rgba(0,0,0,0) 70%),
      linear-gradient(140deg, var(--bg1) 0%, var(--bg2) 60%, var(--bg3) 100%);
    overflow-x:hidden;
  }

  .topbar{
    position:absolute; top:18px; left:0; right:0;
    display:flex; justify-content:space-between; align-items:center;
    padding:0 clamp(12px, 4vw, 32px);
    z-index:5;
  }
  .brand{display:flex; align-items:center; gap:12px}
  .brand img{max-height:68px; filter:drop-shadow(0 2px 6px rgba(0,0,0,.25))}

  .hero{
    position:relative; min-height:100svh; display:flex;
    align-items:flex-start; overflow:hidden; isolation:isolate;
    padding-top: clamp(38px, 7vh, 80px);
  }
  .hero::before{
    content:""; position:absolute; inset:0; pointer-events:none;
    background: radial-gradient(900px 520px at 20% 15%, rgba(0,0,0,.28), rgba(0,0,0,0) 60%);
    z-index:0;
  }

  .phone{
    position:absolute; right:2%; bottom:16%;
    width:min(30vw, 350px);
    filter:drop-shadow(0 22px 45px rgba(0,0,0,.45));
    z-index:1; pointer-events:none; user-select:none;
  }
  .car-bg{
    position:absolute; left:50%; bottom:0;
    transform:translateX(-50%);
    width:min(62vw, 980px); opacity:.98;
    filter:drop-shadow(0 44px 60px rgba(0,0,0,.48));
    z-index:1; pointer-events:none; user-select:none;
  }

  .container{
    width:min(100%, calc(var(--container) + 48px));
    margin:0 auto; padding:0 clamp(16px,4vw,32px);
    position:relative; z-index:2;
  }

  .centered{display:flex; flex-direction:column; align-items:center; text-align:center}
  .title{
    text-transform:uppercase;
    font-size:clamp(32px, 5.2vw, 56px);
    line-height:1.1; letter-spacing:.08em; font-weight:800;
    text-shadow:0 2px 8px rgba(0,0,0,.18);
    margin: 16px 0 8px 0;
  }
  .subtitle{
    font-weight:600; color:var(--muted);
    letter-spacing:.04em; margin:0 0 22px 0;
  }

/* BOTÓN CENTRAL (más grande, más abajo y con pulse) */
.cta{
  display:inline-block;
  margin-top:46px;                /* lo baja un poco */
  padding:18px 38px;              /* tamaño cómodo */
  font-size:20px;
  border-radius:16px;
  background:var(--accent);
  color:#062d26;
  font-weight:800;
  text-decoration:none;
  box-shadow:var(--shadow-md);
  transition:.2s ease;
  animation: pulse 2.2s ease-out infinite;
}

.cta:hover{
  background:var(--accent-hover);
  transform:translateY(-3px);
  color:#eafff9;
  animation-play-state:paused;    /* pausa el pulso al hover */
}

/* Pulso suave basado en sombras */
@keyframes pulse{
  0%   { box-shadow: 0 0 0 0 rgba(0,140,114,.45), var(--shadow-md); }
  70%  { box-shadow: 0 0 0 22px rgba(0,140,114,0), var(--shadow-md); }
  100% { box-shadow: 0 0 0 0 rgba(0,140,114,0), var(--shadow-md); }
}

/* Accesibilidad: si el usuario prefiere menos movimiento, desactiva animación */
@media (prefers-reduced-motion: reduce){
  .cta{ animation:none }
}


  .cards{
    display:flex; gap:18px;
    margin-top: clamp(46px, 9vh, 90px);
    overflow-x:auto; padding-bottom:4px; justify-content:center;
  }
  .card{
    background: linear-gradient(180deg, rgba(10,24,45,.66), rgba(10,24,45,.82));
    border:1px solid rgba(255,255,255,.10);
    border-radius:var(--radius);
    padding:18px; min-width:240px; flex:0 0 240px;
    color:var(--card-fg); box-shadow:0 14px 32px rgba(0,0,0,.34);
    backdrop-filter: blur(6px) saturate(120%);
    transition: transform .15s ease, box-shadow .15s ease, border-color .15s ease;
  }
  .card:hover{ transform: translateY(-2px); box-shadow:0 18px 40px rgba(0,0,0,.4); border-color:rgba(255,255,255,.18)}
  .card h3{margin:0 0 6px 0; font-size:18px; font-weight:800}
  .card p{margin:0; font-size:14px; color:var(--card-muted)}

  footer{
    background:#0f1821; color:var(--muted);
    text-align:center; padding:14px 10px; font-size:14px;
    border-top:2px solid rgba(0,140,114,.35);
  }
  footer a{color:var(--accent); text-decoration:none}
  footer a:hover{text-decoration:underline}

  @media (max-width:980px){
    .phone{display:none}
    .car-bg{width:88vw}
    .brand img{max-height:56px}
    .title{font-size:clamp(26px, 7vw, 40px)}
    .cards{margin-top: clamp(40px, 8vh, 70px)}
  }
</style>
</head>
<body>

  <header class="topbar">
    <div class="brand">
      <a href="{{ url('/') }}" style="display:flex;align-items:center;gap:12px;text-decoration:none">
        <img src="{{ asset('images/logo.png') }}" alt="Logo Nostalgias">
      </a>
    </div>
    <!-- Sin botones en el header -->
    <div></div>
  </header>

  <main class="hero">
    <img class="phone" src="{{ asset('images/hero-phone.png') }}" alt="Teléfono con mapa" loading="eager">
    <img class="car-bg" src="{{ asset('images/hero-car.png') }}" alt="Auto blanco" loading="eager">

    <div class="container centered">
      <h1 class="title">SISTEMA DE RASTREO GPS · RADIO MÓVIL NOSTALGIAS</h1>
      <p class="subtitle">Monitorea tu flota en tiempo real, gestiona alertas y consulta recorridos.</p>

      <!-- BOTÓN CENTRAL -->
      <a href="{{ route('login') }}" class="cta" aria-label="Ir a iniciar sesión">Iniciar sesión</a>

      <div class="cards" aria-label="Funciones">
        <article class="card"><h3>Monitoreo en Tiempo Real</h3><p>Ubicación actual de vehículos.</p></article>
        <article class="card"><h3>Gestión de Alertas y Rutas</h3><p>Avisos y planificación de rutas.</p></article>
        <article class="card"><h3>Registro de Recorridos</h3><p>Historial de viajes detallado.</p></article>
        <article class="card"><h3>Acceso por Roles</h3><p>Permisos diferenciados por usuario.</p></article>
      </div>
    </div>
  </main>

  <footer>
    © {{ date('Y') }} Nostalgias — <a href="{{ url('/') }}">Inicio</a> · <a href="#">Contacto</a>
  </footer>

</body>
</html>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Iniciar sesión — Nostalgias</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
  <style>
    :root{
      --bg1:#0B2537; --bg2:#091A28; --bg3:#0E141B;
      --accent:#008C72; --accent-hover:#006E5A;
      --title:#ffffff; --muted:#cfd6e1;
      --card-bg:#ffffff; --card-fg:#0f1720;
      --radius:18px; --shadow:0 18px 46px rgba(0,0,0,.28);
    }
    *{box-sizing:border-box} html,body{height:100%}
    body{
      margin:0; font-family:"Poppins",system-ui,-apple-system,Segoe UI,Roboto,Arial;
      color:var(--title);
      background:
        radial-gradient(1400px 1000px at 12% 30%, rgba(0,0,0,.35) 0%, rgba(0,0,0,.15) 45%, rgba(0,0,0,0) 70%),
        linear-gradient(140deg, var(--bg1) 0%, var(--bg2) 60%, var(--bg3) 100%);
      display:flex; align-items:center; justify-content:center; padding:24px;
      position:relative; overflow:hidden; isolation:isolate;
    }

    /* Imágenes hero (como en el welcome) */
    .hero-phone, .hero-car{
      position:fixed; z-index:0; pointer-events:none; user-select:none; opacity:.9;
      filter:drop-shadow(0 28px 54px rgba(0,0,0,.45));
    }
    .hero-phone{ right:2%; bottom:12%; width:min(30vw, 360px) }
    .hero-car{ left:50%; bottom:-2%; transform:translateX(-50%); width:min(68vw, 1000px); opacity:.95; filter:drop-shadow(0 44px 60px rgba(0,0,0,.48)) }
    @media (max-width:980px){ .hero-phone{display:none} .hero-car{ width:90vw; bottom:-6% } }

    /* Botones arriba a la derecha */
    .top-right{
      position:fixed; top:18px; right:18px; z-index:2; display:flex; gap:10px;
    }
    .btn-register{
      background:transparent; border:2px solid #0b6bff; color:#0b6bff;
      padding:10px 16px; border-radius:12px; font-weight:700; text-decoration:none;
      transition:.2s ease; backdrop-filter:saturate(120%) blur(2px);
    }
    .btn-register:hover{ background:#0b6bff; color:#fff; transform:translateY(-2px) }

    /* Contenedor tarjeta de login */
    .wrap{
      position:relative; z-index:1;
      width:min(100%, 980px);
      display:grid; grid-template-columns: 1.1fr 1fr;
      border-radius:24px; overflow:hidden; box-shadow:var(--shadow);
    }
    .left{
      background:linear-gradient(180deg, rgba(10,24,45,.66), rgba(10,24,45,.82));
      padding:36px 30px; border-right:1px solid rgba(255,255,255,.08);
    }
    .brand{display:flex; align-items:center; gap:12px; margin-bottom:18px}
    .brand img{height:58px; filter:drop-shadow(0 2px 6px rgba(0,0,0,.25))}
    .left h1{margin:8px 0 6px; font-weight:800; letter-spacing:.06em; text-transform:uppercase; font-size:clamp(20px,2.6vw,28px)}
    .left p{margin:8px 0 0; color:var(--muted); font-weight:600}
    .bullets{display:grid; gap:10px; margin-top:20px; color:#dbe4ee; font-size:15px}
    .bullet{display:flex; gap:10px; align-items:flex-start}
    .bullet i{width:22px; height:22px; border-radius:8px; background:rgba(0,140,114,.18); border:1px solid rgba(0,140,114,.35); display:inline-flex; align-items:center; justify-content:center; font-weight:800; color:#8ff1d5}

    .right{ background:var(--card-bg); color:var(--card-fg); padding:38px 32px; display:flex; flex-direction:column; justify-content:center }
    .title{ font-size:24px; font-weight:800; margin:0 0 8px; color:#0e1a24 }
    .muted{ color:#5b6b7d; margin:0 0 20px }

    .err{
      background:#fff1f1; border:1.6px solid #ffb9b9; color:#7a1010;
      padding:10px 12px; border-radius:12px; margin-bottom:14px; font-size:14px;
    }
    .grp{ margin-bottom:14px }
    label{ display:block; font-size:14px; font-weight:600; margin-bottom:6px; color:#0b2537 }
    input[type="text"], input[type="password"]{
      width:100%; padding:12px 14px; font-size:16px; border-radius:12px;
      border:1.6px solid #e1e6ee; outline:none; transition:border-color .2s ease, box-shadow .2s ease; background:#fff;
    }
    input:focus{ border-color:#b8ced0; box-shadow:0 0 0 4px rgba(0,140,114,.12) }

    .row{ display:flex; align-items:center; justify-content:space-between; gap:10px; margin:6px 0 18px }
    .remember{ display:flex; align-items:center; gap:8px; color:#3c4a59; font-size:14px }
    .link{ color:#0b6bff; text-decoration:none; font-weight:600 }
    .link:hover{ text-decoration:underline }

    .btn{
      width:100%; padding:12px 16px; border:none; border-radius:12px; cursor:pointer;
      background:linear-gradient(180deg, #0b6bff, #0a57d1); color:#fff; font-weight:800; font-size:16px;
      box-shadow:0 12px 28px rgba(11,107,255,.28); transition:.2s ease;
    }
    .btn:hover{ transform:translateY(-2px) }

    @media (max-width:980px){
      .wrap{grid-template-columns:1fr}
      .left{display:none}
    }
  </style>
</head>
<body>

  <!-- Imágenes hero -->
  <img class="hero-phone" src="{{ asset('images/hero-phone.png') }}" alt="" aria-hidden="true">
  <img class="hero-car"   src="{{ asset('images/hero-car.png') }}"   alt="" aria-hidden="true">

  <!-- Botón superior derecho: Registrarse -->
  <div class="top-right">
    @if (Route::has('register'))
      <a href="{{ route('register') }}" class="btn-register" title="Crear cuenta">Registrarse</a>
    @endif
    {{-- Si además quieres el registro de admin con código:
    @if (Route::has('admin.register.code'))
      <a href="{{ route('admin.register.code') }}" class="btn-register" style="border-color:#008C72;color:#008C72">Registrar admin</a>
    @endif
    --}}
  </div>

  <div class="wrap">
    <!-- Branding lateral -->
    <section class="left" aria-label="Bienvenida">
      <div class="brand">
        <a href="{{ url('/') }}"><img src="{{ asset('images/logo.png') }}" alt="Nostalgias"></a>
      </div>
      <h1>Sistema de Rastreo GPS · Radio Móvil Nostalgias</h1>
      <p>Monitorea tu flota en tiempo real, gestiona alertas y consulta recorridos.</p>

      <div class="bullets">
        <div class="bullet"><i>✓</i><span>Seguridad y trazabilidad.</span></div>
        <div class="bullet"><i>✓</i><span>Paneles por rol (Administrador / Operadora / Chofer).</span></div>
        <div class="bullet"><i>✓</i><span>Historial de recorridos y reportes.</span></div>
      </div>
    </section>

    <!-- Formulario de acceso -->
    <section class="right" aria-label="Formulario de acceso">
      <h2 class="title">Iniciar sesión</h2>
      <p class="muted">Escribe tu <strong>usuario o email</strong> y tu contraseña.</p>

      @if ($errors->any())
        <div class="err" role="alert">
          <strong>Revisa los datos:</strong>
          <ul style="margin:6px 0 0 18px;">
            @foreach ($errors->all() as $e)
              <li>{{ $e }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('login.attempt') }}" novalidate>
        @csrf

        <div class="grp">
          <label for="account">Cuenta (usuario o email)</label>
          <input id="account" type="text" name="account" value="{{ old('account') }}" autocomplete="username" autofocus>
        </div>

        <div class="grp">
          <label for="password">Contraseña</label>
          <input id="password" type="password" name="password" autocomplete="current-password">
        </div>

        <div class="row">
          <label class="remember">
            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> Recordarme
          </label>

          @if (Route::has('password.request'))
            <a class="link" href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a>
          @endif
        </div>

        <button class="btn" type="submit">Ingresar</button>
        <p style="color:#5b6b7d; font-size:13px; margin-top:10px">Puedes escribir tu <b>usuario</b> (texto libre) o tu <b>email</b>.</p>
      </form>
    </section>
  </div>
</body>
</html>

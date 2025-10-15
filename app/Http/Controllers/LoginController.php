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

      /* Tema ejecutivo oscuro */
      --card-bg:#1c2530;       /* panel */
      --card-fg:#f1f5f9;       /* texto panel */
      --card-border:rgba(255,255,255,.08);

      --radius:18px;
      --shadow:0 12px 34px rgba(0,0,0,.40);
      --blue:#2563eb;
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

    /* Hero */
    .hero-phone,.hero-car{
      position:fixed; z-index:0; pointer-events:none; user-select:none; opacity:.88;
      filter:drop-shadow(0 28px 54px rgba(0,0,0,.45));
    }
    .hero-phone{ right:2%; bottom:12%; width:min(30vw, 360px) }
    .hero-car{ left:50%; bottom:-2%; transform:translateX(-50%); width:min(68vw, 1000px); opacity:.80; filter:drop-shadow(0 44px 60px rgba(0,0,0,.48)) }
    @media (max-width:1200px){ .hero-phone{display:none} }
    @media (max-width:980px){ .hero-car{ width:90vw; bottom:-6% } }

    /* Top-right */
    .top-right{
      position:fixed; top:18px; right:18px; z-index:2; display:flex; gap:10px;
    }
    .btn-register{
      background:transparent; border:2px solid #7aa3ff; color:#7aa3ff;
      padding:10px 16px; border-radius:12px; font-weight:700; text-decoration:none;
      transition:.2s ease; backdrop-filter:saturate(120%) blur(2px);
    }
    .btn-register:hover{ background:#7aa3ff; color:#fff; transform:translateY(-2px) }

    /* Card */
    .wrap{
      position:relative; z-index:1;
      width:min(100%, 980px);
      display:grid; grid-template-columns:1.1fr 1fr;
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
    .badge{width:22px; height:22px; border-radius:8px; background:rgba(0,140,114,.18); border:1px solid rgba(0,140,114,.35); display:inline-flex; align-items:center; justify-content:center; font-weight:800; color:#8ff1d5}

    .right{
      background: var(--card-bg);
      color: var(--card-fg);
      padding:38px 32px;
      display:flex; flex-direction:column; justify-content:center;
      backdrop-filter: blur(6px) saturate(120%);
      border-left: 1px solid var(--card-border);
    }
    .title{ font-size:24px; font-weight:800; margin:0 0 8px; color:#ffffff }
    .muted{ color:#cfd6e1; margin:0 0 20px }

    .err{
      background:#3b1f20; border:1.6px solid #a94448; color:#ffdcdc;
      padding:10px 12px; border-radius:12px; margin-bottom:14px; font-size:14px;
    }

    .grp{ margin-bottom:14px; position:relative }
    label{ display:block; font-size:14px; font-weight:600; margin-bottom:6px; color:#e2e8f0 }

    /* >>> Campos de entrada oscuros (sin blanco) <<< */
    input[type="text"],
    input[type="email"],
    input[type="password"]{
      width:100%; padding:12px 14px; font-size:16px; border-radius:12px;
      background:#22303f;              /* fondo campo */
      border:1.4px solid #314152;      /* borde */
      color:#e6edf3;                   /* texto */
      outline:0;
      transition:border-color .2s ease, box-shadow .2s ease, background .2s ease;
    }
    input::placeholder{ color:#9fb0c3 }  /* placeholder suave */
    input:focus{
      background:#253546;              /* foco más claro */
      border-color:#4a627a;
      box-shadow:0 0 0 3px rgba(37,99,235,.28);
    }
    /* Corrige autofill de Chrome/Edge */
    input:-webkit-autofill{
      -webkit-text-fill-color:#e6edf3 !important;
      box-shadow:0 0 0 1000px #22303f inset !important;
      transition:background-color 9999s ease-out 0s;
    }
    input:-webkit-autofill:focus{
      box-shadow:0 0 0 1000px #253546 inset !important;
    }

    .toggle-pass{
      position:absolute; right:12px; top:36px; border:0; background:transparent; cursor:pointer;
      font-weight:700; color:#cbd5e1; padding:6px; border-radius:8px;
    }
    .toggle-pass:hover{ color:#ffffff; background:rgba(255,255,255,.06) }

    .caps-hint{
      display:none; font-size:12px; color:#fde68a; background:#3a2d0a; border:1px solid #7c6210;
      padding:6px 8px; border-radius:8px; margin-top:6px;
    }

    .row{ display:flex; align-items:center; justify-content:space-between; gap:10px; margin:6px 0 18px }
    .remember{ display:flex; align-items:center; gap:8px; color:#cbd5e1; font-size:14px }
    .link{ color:#60a5fa; text-decoration:none; font-weight:600 }
    .link:hover{ text-decoration:underline }

    .btn{
      width:100%; padding:12px 16px; border:none; border-radius:12px; cursor:pointer;
      background: linear-gradient(180deg, #2563eb, #1d4ed8);
      color:#fff; font-weight:800; font-size:16px;
      box-shadow:0 8px 20px rgba(37,99,235,.30); transition:.2s ease;
    }
    .btn:hover{ transform:translateY(-2px) }
    .btn:focus-visible{ outline:3px solid #2563eb; outline-offset:2px }

    @media (max-width:980px){
      .wrap{grid-template-columns:1fr}
      .left{display:none}
    }
  </style>
</head>
<body>

  <!-- Hero -->
  <img class="hero-phone" src="{{ asset('images/hero-phone.png') }}" alt="" aria-hidden="true" loading="lazy">
  <img class="hero-car"   src="{{ asset('images/hero-car.png') }}"   alt="" aria-hidden="true" loading="lazy">

  <!-- Top-right -->
  <div class="top-right">
    @if (Route::has('register'))
      <a href="{{ route('register') }}" class="btn-register" title="Crear cuenta">Registrarse</a>
    @endif
    {{-- Si usas registro de admin con código:
    @if (Route::has('admin.register.code'))
      <a href="{{ route('admin.register.code') }}" class="btn-register" style="border-color:#00bfa5;color:#00bfa5">Registrar admin</a>
    @endif
    --}}
  </div>

  <div class="wrap">
    <!-- Branding -->
    <section class="left" aria-label="Bienvenida">
      <div class="brand">
        <a href="{{ url('/') }}"><img src="{{ asset('images/logo.png') }}" alt="Nostalgias"></a>
      </div>
      <h1>Sistema de Rastreo GPS · Radio Móvil Nostalgias</h1>
      <p>Monitorea tu flota en tiempo real, gestiona alertas y consulta recorridos.</p>

      <div class="bullets">
        <div class="bullet"><span class="badge">✓</span><span>Seguridad y trazabilidad.</span></div>
        <div class="bullet"><span class="badge">✓</span><span>Paneles por rol (Administrador / Operadora / Chofer).</span></div>
        <div class="bullet"><span class="badge">✓</span><span>Historial de recorridos y reportes.</span></div>
      </div>
    </section>

    <!-- Login -->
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
          <input id="account" type="text" name="account" value="{{ old('account') }}" autocomplete="username" placeholder="p.ej. juan.perez ó juan@correo.com" autofocus>
          @error('account') <div class="err" style="margin-top:8px">{{ $message }}</div> @enderror
        </div>

        <div class="grp">
          <label for="password">Contraseña</label>
          <input id="password" type="password" name="password" autocomplete="current-password" placeholder="Tu contraseña">
          <button type="button" class="toggle-pass" aria-label="Mostrar u ocultar contraseña" title="Mostrar/Ocultar">👁️</button>
          <div id="capsHint" class="caps-hint">Bloq Mayús activado</div>
          @error('password') <div class="err" style="margin-top:8px">{{ $message }}</div> @enderror
        </div>

        <div class="row">
          <label class="remember">
            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> Recuérdame
          </label>

          @if (Route::has('password.request'))
            <a class="link" href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a>
          @endif
        </div>

        <button class="btn" type="submit">Ingresar</button>
        <p style="color:#cbd5e1; font-size:13px; margin-top:10px">Puedes escribir tu <b>usuario</b> (texto libre) o tu <b>email</b>.</p>
      </form>
    </section>
  </div>

  <script>
    // Toggle mostrar/ocultar contraseña
    (function(){
      const btn = document.querySelector('.toggle-pass');
      const input = document.getElementById('password');
      if(!btn || !input) return;
      btn.addEventListener('click', () => {
        const t = input.getAttribute('type') === 'password' ? 'text' : 'password';
        input.setAttribute('type', t);
        btn.textContent = t === 'password' ? '👁️' : '🙈';
      });
    })();

    // Aviso Bloq Mayús
    (function(){
      const pwd = document.getElementById('password');
      const hint = document.getElementById('capsHint');
      if(!pwd || !hint) return;
      const toggle = (e) => {
        const caps = e.getModifierState && e.getModifierState('CapsLock');
        hint.style.display = caps ? 'block' : 'none';
      };
      pwd.addEventListener('keyup', toggle);
      pwd.addEventListener('keydown', toggle);
      pwd.addEventListener('focus', toggle);
      pwd.addEventListener('blur', ()=> hint.style.display='none');
    })();
  </script>
</body>
</html>

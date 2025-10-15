<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Registro — Nostalgias</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    :root{
      --bg:#0b1b27; --panel:#152434; --panel-2:#101b28;
      --txt:#e5edf5; --muted:#9fb1c4;
      --input:#1c2c3e; --input-br:#2f4661; --input-focus:#3b6ea5;
      --primary:#2563eb; --primary-2:#1e4fd8;
      --ok:#10b981; --warn:#f59e0b; --err:#ef4444;
      --radius:14px; --shadow:0 20px 50px rgba(0,0,0,.35);
    }
    *{box-sizing:border-box} body{margin:0;background:radial-gradient(1000px 600px at 15% 10%,rgba(6,14,22,.45),transparent),linear-gradient(160deg,var(--bg),#0a1722 55%,#0a1620);color:var(--txt);font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial}
    .wrap{min-height:100svh;display:grid;place-items:center;padding:32px}
    .card{width:min(560px,92vw);background:linear-gradient(180deg,var(--panel),var(--panel-2));border:1px solid rgba(255,255,255,.06);border-radius:var(--radius);box-shadow:var(--shadow);padding:24px 22px}
    .h{margin:0 0 14px;font-size:22px;font-weight:800}
    .row{display:grid;grid-template-columns:1fr 1fr;gap:10px}
    .lbl{display:block;font-size:13px;color:var(--muted);margin:10px 0 6px}
    .in{width:100%;background:var(--input);border:1px solid var(--input-br);border-radius:10px;padding:12px 12px;color:var(--txt);outline:none;transition:.15s}
    .in:focus{border-color:var(--input-focus);box-shadow:0 0 0 3px rgba(59,110,165,.25)}
    .btn{width:100%;border:0;border-radius:10px;background:linear-gradient(180deg,var(--primary),var(--primary-2));color:#fff;font-weight:800;padding:12px 14px;margin-top:12px;cursor:pointer}
    .btn:hover{filter:brightness(1.05)}
    .err{color:#fff;background:rgba(239,68,68,.14);border:1px solid rgba(239,68,68,.35);padding:10px 12px;border-radius:10px;margin:8px 0}
    .top-right{position:fixed;top:18px;right:18px}
    .link{color:var(--txt);text-decoration:none;border:1px solid rgba(255,255,255,.18);padding:8px 12px;border-radius:12px}
    .link:hover{background:rgba(255,255,255,.06)}
    .help{color:var(--muted);font-size:13px;margin-top:10px;text-align:center}
    @media (max-width:640px){.row{grid-template-columns:1fr}}
  </style>
</head>
<body>
  <a class="top-right link" href="{{ route('login') }}">← Volver a iniciar sesión</a>

  <div class="wrap">
    <div class="card">
      <h1 class="h">Crear cuenta (Administrador)</h1>

      @if ($errors->any())
        <div class="err">
          @foreach ($errors->all() as $e)
            <div>{{ $e }}</div>
          @endforeach
        </div>
      @endif

      <form method="POST" action="{{ route('register.store') }}" novalidate>
        @csrf

        @if (config('auth.admin_register_code'))
          <label class="lbl">Código de administrador</label>
          <input class="in" type="text" name="admin_code" value="{{ old('admin_code') }}" autocomplete="one-time-code" placeholder="Código provisto en el manual">
        @endif

        <label class="lbl">Nombre completo</label>
        <input class="in" type="text" name="name" value="{{ old('name') }}" autofocus>

        <div class="row">
          <div>
            <label class="lbl">Usuario</label>
            <input class="in" type="text" name="username" value="{{ old('username') }}">
          </div>
          <div>
            <label class="lbl">Email (opcional)</label>
            <input class="in" type="email" name="email" value="{{ old('email') }}">
          </div>
        </div>

        <label class="lbl">Contraseña</label>
        <input class="in" type="password" name="password">

        <label class="lbl">Confirmar contraseña</label>
        <input class="in" type="password" name="password_confirmation">

        <button class="btn" type="submit">Registrarme</button>

        <div class="help">Este registro crea <b>únicamente</b> cuentas con rol <b>Administrador</b>.</div>
      </form>
    </div>
  </div>
</body>
</html>

<?php

namespace App\Http\Controllers;

use App\Models\Conductor;
use App\Models\User;
use App\Services\SmsSender;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Log;
use App\Notifications\ConductorCuentaCreada;

class ConductorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /* =======================================================
     | LISTADO
     |======================================================= */
    public function index(Request $request)
    {
        $query = Conductor::query();

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                  ->orWhere('apellido', 'like', "%{$search}%")
                  ->orWhere('ci', 'like', "%{$search}%")
                  ->orWhere('numero_movil', 'like', "%{$search}%");
            });
        }

        $conductores = $query->latest()->paginate(12);

        return view('admin.conductores.index', compact('conductores'));
    }

    /* =======================================================
     | FORM CREAR
     |======================================================= */
    public function create()
    {
        return view('admin.conductores.create');
    }

    /* =======================================================
     | GUARDAR
     |  - Crea Conductor
     |  - (Opcional) Crea User con usuario/contraseña que ESCRIBES
     |  - Envía SMS de bienvenida con usuario + contraseña + link
     |======================================================= */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre'        => 'required|string|max:120',
            'apellido'      => 'required|string|max:120',
            'ci'            => 'required|string|max:30|unique:conductors,ci',
            'licencia'      => 'nullable|string|max:30',
            'celular'       => 'nullable|string|max:30',
            'numero_movil'  => 'nullable|string|max:30',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            // credenciales que se escriben en el formulario
            'user_username' => 'nullable|string|max:120|unique:users,username',
            'user_email'    => 'nullable|string|max:190|unique:users,email',
            'user_password' => 'nullable|string|min:6|max:100',
        ]);

        $payload = null; // datos para el SMS, se envían post-commit

        DB::transaction(function () use ($request, &$payload) {
            // 1) Crear Conductor
            $conductorPayload = $request->only(['nombre','apellido','ci','licencia','celular','numero_movil']);

            if ($request->hasFile('foto')) {
                $conductorPayload['foto'] = $request->file('foto')->store('conductores', 'public');
            }

            $conductor = Conductor::create($conductorPayload);

            // 2) Crear usuario solo si hay username o email
            if ($request->filled('user_username') || $request->filled('user_email')) {
                $plain = $request->filled('user_password') ? $request->user_password : null;

                $user = User::create([
                    'name'         => $conductor->nombre.' '.$conductor->apellido,
                    'username'     => $request->user_username ?: null,
                    'email'        => $request->user_email ?: null,
                    'password'     => Hash::make($plain ?: Str::password(10)), // si no pusiste, generamos interna
                    'role'         => 'conductor',
                    'conductor_id' => $conductor->id,
                    'phone'        => $conductor->celular ?: $conductor->numero_movil,
                    'is_active'    => true,
                ]);

                if (Schema::hasColumn('conductors', 'user_id')) {
                    $conductor->user_id = $user->id;
                    $conductor->save();
                }

                // payload para SMS de bienvenida
                $payload = [
                    'nombre'   => $conductor->nombre.' '.$conductor->apellido,
                    'phone'    => $user->phone,
                    'username' => $user->username ?: $user->email,
                    'password' => $plain, // contraseña que escribiste (si la diste)
                ];
            }
        });

        // 3) Enviar SMS solo si se guardó todo OK
        DB::afterCommit(function () use ($payload) {
            if (!$payload) return;

            $to = $this->formatPhone($payload['phone'] ?? null);
            if (!$to) {
                Log::warning('[SMS Bienvenida] Número vacío o inválido', ['phone' => $payload['phone'] ?? null]);
                return;
            }

            $loginUrl = rtrim(config('app.url'), '/').'/login';
            $mensaje  = "¡Bienvenido {$payload['nombre']}! ".
                        "Usuario: {$payload['username']}".
                        (!empty($payload['password']) ? " | Contraseña: {$payload['password']}" : "").
                        " | Accede: {$loginUrl}";

            Log::info('[SMS Bienvenida] Payload a enviar', ['to' => $to, 'msg' => $mensaje]);

            // Enviar SMS (sin parámetros extras)
            app(SmsSender::class)->send($to, $mensaje);
        });

        return redirect()
            ->route('admin.conductores.index')
            ->with('success', 'Conductor creado. Se enviaron las credenciales por SMS.');
    }

    /* =======================================================
     | DETALLE
     |======================================================= */
    public function show($id)
    {
        $conductor = Conductor::with('user')->findOrFail($id);
        return view('admin.conductores.show', compact('conductor'));
    }

    /* =======================================================
     | FORM EDITAR
     |======================================================= */
    public function edit($id)
    {
        $conductor = Conductor::findOrFail($id);
        return view('admin.conductores.edit', compact('conductor'));
    }

    /* =======================================================
     | ACTUALIZAR
     |  - Actualiza Conductor y User
     |  - Si escribes nueva contraseña, la guarda y la reenvía por SMS
     |======================================================= */
    public function update(Request $request, $id)
    {
        $conductor = Conductor::with('user')->findOrFail($id);

        $data = $request->validate([
            'nombre'        => 'required|string|max:120',
            'apellido'      => 'required|string|max:120',
            'ci'            => ['required','string','max:30', Rule::unique('conductors','ci')->ignore($conductor->id)],
            'licencia'      => 'nullable|string|max:30',
            'celular'       => 'nullable|string|max:30',
            'numero_movil'  => 'nullable|string|max:30',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'user_username' => [
                'nullable','string','max:120',
                Rule::unique('users','username')->ignore(optional($conductor->user)->id),
            ],
            'user_email'    => [
                'nullable','string','max:190',
                Rule::unique('users','email')->ignore(optional($conductor->user)->id),
            ],
            'user_password' => 'nullable|string|min:6|max:100', // si la escribes, se envía
        ]);

        $payload = null;

        DB::transaction(function () use ($request, $conductor, &$payload) {
            // 1) Actualizar Conductor
            $conductor->fill($request->only(['nombre','apellido','ci','licencia','celular','numero_movil']));
            if ($request->hasFile('foto')) {
                $conductor->foto = $request->file('foto')->store('conductores', 'public');
            }
            $conductor->save();

            // 2) Usuario: actualizar o crear
            $user     = $conductor->user;
            $username = $request->user_username ?: ($user?->username ?? null);
            $email    = $request->user_email ?: ($user?->email ?? null);
            $phone    = $conductor->celular ?: $conductor->numero_movil;
            $plain    = $request->filled('user_password') ? $request->user_password : null;

            if ($user) {
                $user->name     = $conductor->nombre.' '.$conductor->apellido;
                $user->username = $username;
                $user->email    = $email;
                $user->phone    = $phone;
                if ($plain) {
                    $user->password = Hash::make($plain);
                }
                $user->save();
            } elseif ($username || $email) {
                $user = User::create([
                    'name'         => $conductor->nombre.' '.$conductor->apellido,
                    'username'     => $username,
                    'email'        => $email,
                    'password'     => Hash::make($plain ?: Str::password(10)),
                    'role'         => 'conductor',
                    'conductor_id' => $conductor->id,
                    'phone'        => $phone,
                    'is_active'    => true,
                ]);

                if (Schema::hasColumn('conductors','user_id')) {
                    $conductor->user_id = $user->id;
                    $conductor->save();
                }
            }

            if (($user?->username || $user?->email) && $phone) {
                $payload = [
                    'nombre'   => $conductor->nombre.' '.$conductor->apellido,
                    'phone'    => $phone,
                    'username' => $user->username ?: $user->email,
                    'password' => $plain, // solo si la escribiste en el form
                ];
            }
        });

        DB::afterCommit(function () use ($payload) {
            if (!$payload) return;

            $to = $this->formatPhone($payload['phone'] ?? null);
            if (!$to) {
                Log::warning('[SMS Actualización] Número vacío o inválido', ['phone' => $payload['phone'] ?? null]);
                return;
            }

            $loginUrl = rtrim(config('app.url'), '/').'/login';
            $mensaje  = "Actualización {$payload['nombre']}. ".
                        "Usuario: {$payload['username']}".
                        (!empty($payload['password']) ? " | Contraseña: {$payload['password']}" : "").
                        " | Accede: {$loginUrl}";

            Log::info('[SMS Actualización] Payload a enviar', ['to' => $to, 'msg' => $mensaje]);

            // Enviar SMS (sin parámetros extras)
            app(SmsSender::class)->send($to, $mensaje);
        });

        return redirect()
            ->route('admin.conductores.index')
            ->with('success', 'Conductor actualizado. Se enviaron las credenciales por SMS.');
    }

    /* =======================================================
     | ELIMINAR
     |======================================================= */
    public function destroy($id)
    {
        $conductor = Conductor::with('user')->findOrFail($id);

        if ($conductor->user) {
            $conductor->user->delete();
        }

        $conductor->delete();

        return redirect()
            ->route('admin.conductores.index')
            ->with('success', 'Conductor eliminado correctamente.');
    }

    /* =======================================================
     | CREAR CUENTA (desde ficha del chofer) — opcional
     |======================================================= */
    public function crearCuenta(Request $request, Conductor $conductor)
    {
        $request->validate([
            'user_username' => 'nullable|string|max:120|unique:users,username',
            'email'         => 'nullable|string|max:190|unique:users,email',
            'password'      => 'nullable|string|min:6|max:100',
        ]);

        $plain = $request->filled('password') ? $request->password : Str::password(10);

        $user = User::create([
            'name'         => $conductor->nombre.' '.$conductor->apellido,
            'username'     => $request->user_username ?: null,
            'email'        => $request->email ?: null,
            'password'     => Hash::make($plain),
            'role'         => 'conductor',
            'conductor_id' => $conductor->id,
            'phone'        => $conductor->celular ?: $conductor->numero_movil,
            'is_active'    => true,
        ]);

        if (Schema::hasColumn('conductors','user_id')) {
            $conductor->user_id = $user->id;
            $conductor->save();
        }

        // Enviar SMS con credenciales
        $to = $this->formatPhone($user->phone);
        if ($to) {
            $loginUrl = rtrim(config('app.url'), '/').'/login';
            $mensaje  = "Hola {$conductor->nombre}, tu cuenta fue creada. ".
                        "Usuario: ".($user->username ?: $user->email)." | ".
                        "Contraseña: {$plain} | Accede: {$loginUrl}";
            Log::info('[SMS CrearCuenta] Payload a enviar', ['to' => $to, 'msg' => $mensaje]);
            app(SmsSender::class)->send($to, $mensaje);
        }

        return back()->with('success', 'Cuenta creada y acceso enviado al chofer.');
    }

    /* =======================================================
     | REENVIAR ENLACE DE ACCESO (si usas reset por email) — opcional
     |======================================================= */
    public function resetPass(Conductor $conductor)
    {
        $user = $conductor->user;
        if (!$user) {
            return back()->with('error', 'Este chofer no tiene cuenta.');
        }

        $resetUrl = null;
        if ($user->email) {
            $token = Password::broker()->createToken($user);
            $resetUrl = url(route('password.reset', [
                'token' => $token,
                'email' => $user->email,
            ], false));

            $user->notify(new ConductorCuentaCreada(
                $conductor->nombre.' '.$conductor->apellido,
                $user->email,
                $user->phone,
                $resetUrl
            ));
        }

        // SMS con link (opcional)
        $sms = app(SmsSender::class);
        $to  = $this->formatPhone($user->phone ?: $conductor->celular ?: $conductor->numero_movil);
        if ($to && $resetUrl) {
            $msg = "Hola {$conductor->nombre}, aquí tienes el enlace para acceder: {$resetUrl}";
            Log::info('[SMS ResetPass] Payload a enviar', ['to' => $to, 'msg' => $msg]);
            $sms->send($to, $msg);
        }

        return back()->with('success', 'Acceso reenviado correctamente.');
    }

    /* =======================================================
     | Helpers
     |======================================================= */

    /**
     * Normaliza un número a E.164 usando el prefijo por defecto.
     */
    private function formatPhone(?string $raw): ?string
    {
        $raw = trim((string) $raw);
        if ($raw === '') return null;

        // Si ya viene en E.164, lo dejamos
        if (preg_match('/^\+\d{6,15}$/', $raw)) {
            return $raw;
        }

        // Elimina espacios y guiones
        $digits = preg_replace('/\D+/', '', $raw) ?: '';

        // Si está en 00-prefijo internacional
        if (str_starts_with($digits, '00')) {
            return '+'.substr($digits, 2);
        }

        $prefix = config('services.twilio.default_country_code', env('SMS_DEFAULT_COUNTRY_CODE', '+591'));
        $prefix = ltrim($prefix, '+');

        return '+'.$prefix.$digits;
    }
}

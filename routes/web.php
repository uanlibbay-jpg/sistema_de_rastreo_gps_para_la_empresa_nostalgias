<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeRedirectController;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ConductorController;
use App\Http\Controllers\VehiculoController;
use App\Http\Controllers\DispositivoController;
use App\Http\Controllers\OperadoraController;
use App\Http\Controllers\LocalizacionController;
use App\Http\Controllers\TrackerController; // opcional
use App\Http\Controllers\TrackerStreamController;

use App\Services\SmsSender;

/* ===========================
|  Público / Auth
|=========================== */
Route::view('/', 'welcome')->name('welcome');

Auth::routes();

Route::get('/home', HomeRedirectController::class)
    ->name('home')
    ->middleware('auth');

// (Opcional) mantener explícitos
Route::get('/login',  [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
Route::post('/logout',[LoginController::class, 'logout'])->name('logout');

/* >>> REGISTRO (nombre 'register') <<< */
Route::middleware('guest')->group(function () {
    Route::get('/register',  [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
});

/* ===========================
|  Twilio: Status Callback
|=========================== */
Route::post('/twilio/status-callback', function (Request $request) {
    \Log::info('[Twilio Status Callback]', $request->all());
    return response('ok', 200);
})->name('twilio.status-callback');

/* ===========================
|  Rutas de prueba (opcionales)
|=========================== */
Route::get('/sms-test', function (SmsSender $sms) {
    $sid = $sms->send('69457787', 'Prueba Nostalgias SMS');
    return 'Mensaje SID: '.($sid ?? 'ERROR (ver logs)');
});
Route::get('/sms-test-plain', function (SmsSender $sms) {
    $sid = $sms->send('69457787', 'Nostalgias usuario demo pass 123456');
    return 'Mensaje SID: '.($sid ?? 'ERROR (ver logs)');
});

/* ===========================
|  Panel ADMIN (solo admin)
|=========================== */
Route::middleware(['auth','role:admin'])
    ->prefix('admin')->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/',          [AdminController::class, 'index'])->name('index');
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

        // Móviles
        Route::get('/moviles',             [AdminController::class, 'moviles'])->name('moviles');
        Route::get('/moviles/{conductor}', [AdminController::class, 'movilShow'])->name('moviles.show');

        // Localización (mapa)
        Route::get('/localizacion', [LocalizacionController::class, 'index'])->name('localizacion');

        // Alias opcional
        Route::get('/gps', [LocalizacionController::class, 'index'])->name('gps');

        // Feeds para el mapa
        Route::get('/gps/ultimas',                 [LocalizacionController::class, 'ultimas'])->name('gps.ultimas');

        // Vista de trazo por dispositivo
        Route::get('/gps/trayecto/disp/{id}',      [LocalizacionController::class, 'trayectoDisp'])->name('gps.trayecto.disp');

        // >>> Datos JSON del trazo
        Route::get('/gps/trayecto/disp/{id}/data', [LocalizacionController::class, 'trayectoDispData'])->name('gps.trayecto.disp.data');

        // >>> Exportación CSV del trazo  (NUEVA RUTA)
        Route::get('/gps/trayecto/disp/{id}/csv',  [LocalizacionController::class, 'trayectoDispCsv'])->name('gps.trayecto.disp.csv');

        // SSE: stream en vivo
        Route::get('/stream/ubicaciones', [TrackerStreamController::class, 'latest'])->name('stream.ubicaciones');

        // Dispositivos
        Route::get('/dispositivos',                    [DispositivoController::class, 'index'])->name('dispositivos.index');
        Route::get('/dispositivos/create',             [DispositivoController::class, 'create'])->name('dispositivos.create');
        Route::post('/dispositivos/create',            [DispositivoController::class, 'store'])->name('dispositivos.store');
        Route::get('/dispositivos/{dispositivo}',      [DispositivoController::class, 'show'])->name('dispositivos.show');
        Route::get('/dispositivos/{dispositivo}/edit', [DispositivoController::class, 'edit'])->name('dispositivos.edit');
        Route::put('/dispositivos/{dispositivo}',      [DispositivoController::class, 'update'])->name('dispositivos.update');
        Route::delete('/dispositivos/{dispositivo}',   [DispositivoController::class, 'destroy'])->name('dispositivos.destroy');

        // Conductores
        Route::get('/conductores',           [ConductorController::class, 'index'])->name('conductores.index');
        Route::get('/conductores/create',    [ConductorController::class, 'create'])->name('conductores.create');
        Route::post('/conductores/create',   [ConductorController::class, 'store'])->name('conductores.store');
        Route::get('/conductores/{id}',      [ConductorController::class, 'show'])->name('conductores.show');
        Route::get('/conductores/{id}/edit', [ConductorController::class, 'edit'])->name('conductores.edit');
        Route::put('/conductores/{id}',      [ConductorController::class, 'update'])->name('conductores.update');
        Route::delete('/conductores/{id}',   [ConductorController::class, 'destroy'])->name('conductores.destroy');

        // Acciones de cuenta chofer
        Route::post('/conductores/{conductor}/crear-cuenta', [ConductorController::class, 'crearCuenta'])->name('conductores.crear-cuenta');
        Route::post('/conductores/{conductor}/reset-pass',   [ConductorController::class, 'resetPass'])->name('conductores.reset-pass');

        // Vehículos
        Route::get('/vehiculos',           [VehiculoController::class, 'index'])->name('vehiculos.index');
        Route::get('/vehiculos/create',    [VehiculoController::class, 'create'])->name('vehiculos.create');
        Route::post('/vehiculos/create',   [VehiculoController::class, 'store'])->name('vehiculos.store');
        Route::get('/vehiculos/{id}',      [VehiculoController::class, 'show'])->name('vehiculos.show');
        Route::get('/vehiculos/{id}/edit', [VehiculoController::class, 'edit'])->name('vehiculos.edit');
        Route::put('/vehiculos/{id}',      [VehiculoController::class, 'update'])->name('vehiculos.update');
        Route::delete('/vehiculos/{id}',   [VehiculoController::class, 'destroy'])->name('vehiculos.destroy');

        // Operadoras
        Route::get('/operadoras',         [OperadoraController::class, 'index'])->name('operadoras.index');
        Route::get('/operadoras/create',  [OperadoraController::class, 'create'])->name('operadoras.create');
        Route::post('/operadoras/create', [OperadoraController::class, 'store'])->name('operadoras.store');
        Route::get('/operadoras/{id}',    [OperadoraController::class, 'show'])->name('operadoras.show');
        Route::get('/operadoras/{id}/edit',[OperadoraController::class, 'edit'])->name('operadoras.edit');
        Route::put('/operadoras/{id}',    [OperadoraController::class, 'update'])->name('operadoras.update');
        Route::delete('/operadoras/{id}', [OperadoraController::class, 'destroy'])->name('operadoras.destroy');
    });

/* ===========================
|  Panel OPERADORA
|=========================== */
Route::middleware(['auth','role:operadora'])
    ->prefix('operadora')->name('operadora.')
    ->group(function () {
        Route::view('/dashboard', 'operadora.dashboard')->name('dashboard');
    });

/* ===========================
|  Panel CONDUCTOR
|=========================== */
Route::middleware(['auth','role:conductor'])
    ->prefix('conductor')->name('conductor.')
    ->group(function () {
        Route::view('/dashboard', 'conductor.dashboard')->name('dashboard');
    });

/* ===========================
|  API común (web guard)
|=========================== */
Route::get('/api/dispositivos/ubicaciones', [DispositivoController::class, 'ubicaciones'])
    ->name('api.dispositivos.ubicaciones')
    ->middleware('auth');

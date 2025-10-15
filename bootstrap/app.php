<?php

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Http\Kernel as HttpKernel;
use App\Http\Kernel as AppHttpKernel;
use Illuminate\Contracts\Console\Kernel as ConsoleKernel;
use App\Console\Kernel as AppConsoleKernel;
use Illuminate\Contracts\Debug\ExceptionHandler as ExceptionHandlerContract;
use App\Exceptions\Handler as ExceptionHandler;

/*
|--------------------------------------------------------------------------
| Create The Application
|--------------------------------------------------------------------------
|
| This creates the application instance that serves as the "glue" for all
| the components of Laravel, and is the IoC container for the system.
|
*/

$app = new Application(
    $_ENV['APP_BASE_PATH'] ?? dirname(__DIR__)
);

/*
|--------------------------------------------------------------------------
| Bind Important Interfaces
|--------------------------------------------------------------------------
|
| Here we bind some important interfaces into the container so we will be
| able to resolve them when needed. The kernels serve the incoming
| requests to this application from both the web and CLI.
|
*/

$app->singleton(HttpKernel::class, AppHttpKernel::class);
$app->singleton(ConsoleKernel::class, AppConsoleKernel::class);
$app->singleton(ExceptionHandlerContract::class, ExceptionHandler::class);

/*
|--------------------------------------------------------------------------
| Return The Application
|--------------------------------------------------------------------------
|
| This script returns the application instance. The calling script can then
| use it to run the application and send the responses back to the browser.
|
*/

return $app;

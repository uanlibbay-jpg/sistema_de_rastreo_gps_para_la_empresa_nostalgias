<?php

// routes/api.php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/tracker/ubicaciones/latest', function () {
    $rows = DB::select("
      SELECT u.*
      FROM ubicaciones u
      JOIN (
        SELECT dispositivo_id, MAX(id) AS max_id
        FROM ubicaciones
        GROUP BY dispositivo_id
      ) t ON t.max_id = u.id
      ORDER BY u.recibido_at DESC
    ");
    return response()->json($rows);
})->name('api.tracker.ubicaciones.latest');

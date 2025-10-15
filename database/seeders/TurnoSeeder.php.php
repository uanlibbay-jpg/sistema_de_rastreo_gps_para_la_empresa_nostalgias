<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TurnoSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['nombre' => 'Mañana', 'created_at'=>now(), 'updated_at'=>now()],
            ['nombre' => 'Tarde',  'created_at'=>now(), 'updated_at'=>now()],
            ['nombre' => 'Noche',  'created_at'=>now(), 'updated_at'=>now()],
        ];

        foreach ($rows as $r) {
            DB::table('turnos')->updateOrInsert(['nombre'=>$r['nombre']], $r);
        }
    }
}

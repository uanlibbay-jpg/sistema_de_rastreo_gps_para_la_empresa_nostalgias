<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Conductor;
use App\Models\Operadora;

class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'password' => Hash::make('password'), 'role' => 'admin']
        );

        // Conductor + usuario
        $conductor = Conductor::firstOrCreate(
            ['ci' => 'C-100'],
            ['nombre' => 'Juan','apellido' => 'Perez','celular' => '70000000','licencia' => 'LIC-1','numero_movil'=>'M-1']
        );
        User::firstOrCreate(
            ['email' => 'conductor@example.com'],
            ['name' => 'Conductor Demo','password' => Hash::make('password'),'role'=>'conductor','conductor_id'=>$conductor->id]
        );

        // Operadora + usuario
        $operadora = Operadora::firstOrCreate(
            ['ci' => 'O-100'],
            ['nombre' => 'Maria','apellido'=>'Lopez','celular'=>'70000001','fecha_ingreso'=>now()->toDateString(),'horario'=>'tarde']
        );
        User::firstOrCreate(
            ['email' => 'operadora@example.com'],
            ['name'=>'Operadora Demo','password'=>Hash::make('password'),'role'=>'operadora','operadora_id'=>$operadora->id]
        );
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\ModuloFormativo;

class MatriculaSeeder extends Seeder
{   

    public function run(): void
    {
        $segundoDAPW3 = ModuloFormativo::where('codigo_ciclo', 'DAPW3')->where('curso_escolar', 'SEGUNDO')->pluck('id');
        $primeroDAM3 = ModuloFormativo::where('codigo_ciclo', 'DAM3')->where('curso_escolar', 'PRIMERO')->pluck('id');

        User::where('id', 1)->first()->modulos_matriculados()->attach($segundoDAPW3);
        User::where('id', 2)->first()->modulos_matriculados()->attach($primeroDAM3);
        User::where('id', 3)->first()->modulos_matriculados()->attach($primeroDAPW3);
        User::where('id', 4)->first()->modulos_matriculados()->attach($primeroDAM3);
    }
}

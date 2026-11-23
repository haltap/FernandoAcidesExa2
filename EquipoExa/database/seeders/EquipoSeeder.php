<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Equipo;

class EquipoSeeder extends Seeder
{
protected $equipo = 'equipo';

    public function run(): void
    {
        if(Equipo::count === 0)
            {
                Equipo::factory(10)->create(); 
            }
    }
}

<?php

namespace Database\Factories;

use App\Models\Equipo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Equipo>
 */
class EquipoFactory extends Factory
{

protected $model = "models";
    public function definition(): array
    {
        return [
            'fecha_adquisicion' => 'date',
        ];
    }
}

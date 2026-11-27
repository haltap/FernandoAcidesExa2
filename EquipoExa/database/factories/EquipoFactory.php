<?php

namespace Database\Factories;

use App\Models\Equipo;
use Illuminate\Database\Eloquent\Factories\Factory;

class EquipoFactory extends Factory
{
    protected $model = Equipo::class;

    public function definition(): array
    {
        return [
            'codigo' => fake()->unique()->bothify('EQ-####-???'),
            'nombre' => fake()->randomElement([
                'Laptop Corporativa',
                'Desktop Oficina',
                'Monitor LED 24"',
                'Impresora LaserJet',
                'Router Empresarial',
                'Switch de Red',
                'Tablet de Campo',
                'UPS de Respaldo',
            ]),
            'marca' => fake()->randomElement([
                'Dell',
                'HP',
                'Lenovo',
                'Cisco',
                'Epson',
                'APC',
            ]),
            'fecha_adquisicion' => fake()->dateTimeBetween('-3 years', 'today')->format('Y-m-d'),
            'estado' => fake()->randomElement(['disponible', 'asignado', 'mantenimiento']),
        ];
    }
}
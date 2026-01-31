<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DetallesTrabajo;
use Carbon\Carbon;

class Detalles extends Seeder
{
    public function run(): void
    {
        $detalles = [
            ['trabajo_id' => 1,  'modalidad' => 'presencial', 'jornada' => 'tiempo_completo', 'fechaPublicacion' => '2025-01-20 08:00:00'],
            ['trabajo_id' => 2,  'modalidad' => 'presencial', 'jornada' => 'tiempo_completo', 'fechaPublicacion' => '2025-01-19 09:30:00'],
            ['trabajo_id' => 3,  'modalidad' => 'hibrido',    'jornada' => 'tiempo_completo', 'fechaPublicacion' => '2025-01-18 10:15:00'],
            ['trabajo_id' => 4,  'modalidad' => 'presencial', 'jornada' => 'tiempo_completo', 'fechaPublicacion' => '2025-01-17 11:00:00'],
            ['trabajo_id' => 5,  'modalidad' => 'remoto',     'jornada' => 'tiempo_completo', 'fechaPublicacion' => '2025-01-20 14:20:00'],
            ['trabajo_id' => 6,  'modalidad' => 'presencial', 'jornada' => 'tiempo_completo', 'fechaPublicacion' => '2025-01-19 08:45:00'],
            ['trabajo_id' => 7,  'modalidad' => 'presencial', 'jornada' => 'tiempo_completo', 'fechaPublicacion' => '2025-01-16 07:00:00'],
            ['trabajo_id' => 8,  'modalidad' => 'hibrido',    'jornada' => 'tiempo_completo', 'fechaPublicacion' => '2025-01-20 16:30:00'],
            ['trabajo_id' => 9,  'modalidad' => 'presencial', 'jornada' => 'medio_tiempo',    'fechaPublicacion' => '2025-01-18 09:00:00'],
            ['trabajo_id' => 10, 'modalidad' => 'presencial', 'jornada' => 'tiempo_completo', 'fechaPublicacion' => '2025-01-15 12:00:00'],
            ['trabajo_id' => 11, 'modalidad' => 'presencial', 'jornada' => 'tiempo_completo', 'fechaPublicacion' => '2025-01-19 10:00:00'],
            ['trabajo_id' => 12, 'modalidad' => 'presencial', 'jornada' => 'tiempo_completo', 'fechaPublicacion' => '2025-01-17 08:30:00'],
            ['trabajo_id' => 13, 'modalidad' => 'remoto',     'jornada' => 'tiempo_completo', 'fechaPublicacion' => '2025-01-20 11:15:00'],
            ['trabajo_id' => 14, 'modalidad' => 'presencial', 'jornada' => 'tiempo_completo', 'fechaPublicacion' => '2025-01-16 15:45:00'],
            ['trabajo_id' => 15, 'modalidad' => 'presencial', 'jornada' => 'tiempo_completo', 'fechaPublicacion' => '2025-01-19 09:00:00'],
            ['trabajo_id' => 16, 'modalidad' => 'presencial', 'jornada' => 'tiempo_completo', 'fechaPublicacion' => '2025-01-18 07:30:00'],
            ['trabajo_id' => 17, 'modalidad' => 'hibrido',    'jornada' => 'tiempo_completo', 'fechaPublicacion' => '2025-01-20 13:00:00'],
            ['trabajo_id' => 18, 'modalidad' => 'presencial', 'jornada' => 'tiempo_completo', 'fechaPublicacion' => '2025-01-17 10:20:00'],
            ['trabajo_id' => 19, 'modalidad' => 'presencial', 'jornada' => 'tiempo_completo', 'fechaPublicacion' => '2025-01-16 14:00:00'],
            ['trabajo_id' => 20, 'modalidad' => 'hibrido',    'jornada' => 'tiempo_completo', 'fechaPublicacion' => '2025-01-20 17:00:00'],
        ];

        foreach ($detalles as $detalle) {
            DetallesTrabajo::updateOrCreate(
                ['trabajo_id' => $detalle['trabajo_id']],
                [
                    'modalidad' => $detalle['modalidad'],
                    'jornada' => $detalle['jornada'],
                    // Usamos Carbon para asegurar el formato DateTime correcto
                    'fechaPublicacion' => Carbon::parse($detalle['fechaPublicacion']),
                ]
            );
        }
    }
}

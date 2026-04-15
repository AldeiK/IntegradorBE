<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Level;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(InitialJsonSeeder::class);

        $levels = [
            [
                'code' => 'PK',
                'title' => 'Preescolar',
                'description' => 'Colores, contar, comparar, agrupar y reconocer patrones.',
                'lessons' => 205,
                'position' => 1,
                'activities' => [
                    'Identificación de colores (elige el color correcto)',
                    'Contar objetos del 1 al 10',
                    'Clasificación (agrupar por color, tamaño o forma)',
                    'Comparar cantidades (más, menos)',
                    'Secuencias simples (rojo-azul-rojo-¿?)'
                ]
            ],
            [
                'code' => 'J',
                'title' => 'Jardín de infantes',
                'description' => 'Suma, resta, medición, valor posicional y comparación.',
                'lessons' => 205,
                'position' => 2,
                'activities' => [
                    'Sumas básicas con apoyo visual (manzanas, bloques)',
                    'Restas simples (quitar objetos)',
                    'Valor posicional (decenas y unidades)'
                ]
            ],
            [
                'code' => '1',
                'title' => '1ª División',
                'description' => 'Contar, sumar, restar y tiempo.',
                'lessons' => 205,
                'position' => 3,
                'activities' => [
                    'Contar objetos (del 1 al 100)',
                    'Secuencias numéricas (¿qué número falta?)',
                    'Sumas simples con imágenes'
                ]
            ],
            [
                'code' => '2',
                'title' => '2º Grado',
                'description' => 'Suma, resta, monedas y medidas.',
                'lessons' => 201,
                'position' => 4,
                'activities' => [
                    'Sumas y restas sin llevar y con llevar',
                    'Problemas de compra con monedas',
                    'Medidas de longitud (cm, m)'
                ]
            ],
            [
                'code' => '3',
                'title' => '3º de primaria',
                'description' => 'Resta, multiplicación y división.',
                'lessons' => 225,
                'position' => 5,
                'activities' => [
                    'Multiplicaciones básicas (1–10)',
                    'Divisiones exactas simples',
                    'Problemas con multiplicaciones'
                ]
            ],
            [
                'code' => '4',
                'title' => '4º de primaria',
                'description' => 'Multiplicación, división, fracciones y área.',
                'lessons' => 297,
                'position' => 6,
                'activities' => [
                    'Multiplicación de 2–3 cifras',
                    'División larga paso a paso',
                    'Fracciones equivalentes'
                ]
            ],
            [
                'code' => '5',
                'title' => '5º curso',
                'description' => 'Fracciones, números mixtos y decimales.',
                'lessons' => 201,
                'position' => 7,
                'activities' => [
                    'Suma y resta de fracciones',
                    'Multiplicación de fracciones',
                    'Conversión de fracción → decimal'
                ]
            ],
            [
                'code' => '6',
                'title' => '6º de primaria',
                'description' => 'Fracciones, álgebra, volumen y probabilidad.',
                'lessons' => 172,
                'position' => 8,
                'activities' => [
                    'Multiplicación y división de fracciones complejas',
                    'Problemas con porcentajes',
                    'Introducción al álgebra: uso de la x'
                ]
            ],
            [
                'code' => '7',
                'title' => '7º curso',
                'description' => 'Álgebra, porcentajes, funciones y Pitágoras.',
                'lessons' => 172,
                'position' => 9,
                'activities' => [
                    'Ecuaciones lineales',
                    'Expresiones algebraicas (reducir términos semejantes)',
                    'Fracciones algebraicas'
                ]
            ],
        ];

        foreach ($levels as $levelData) {
            $activities = $levelData['activities'];
            unset($levelData['activities']);

            $level = Level::updateOrCreate(
                ['code' => $levelData['code']],
                $levelData
            );

            foreach ($activities as $index => $title) {
                Activity::updateOrCreate(
                    [
                        'level_id' => (string) ($level->_id ?? $level->id),
                        'position' => $index + 1,
                    ],
                    [
                        'title' => $title,
                    ]
                );
            }
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class InitialJsonSeeder extends Seeder
{
    public function run(): void
    {
        $basePath = database_path('seeders/json');

        $usersFile = $basePath . '/users.json';
        $coursesFile = $basePath . '/courses.json';
        $tasksFile = $basePath . '/tasks.json';

        $users = file_exists($usersFile)
            ? json_decode(file_get_contents($usersFile), true)
            : [];

        $courses = file_exists($coursesFile)
            ? json_decode(file_get_contents($coursesFile), true)
            : [];

        $tasks = file_exists($tasksFile)
            ? json_decode(file_get_contents($tasksFile), true)
            : [];

        // Limpiar colecciones
        User::truncate();
        Course::truncate();
        Task::truncate();

        $userMap = [];
        $courseMap = [];

        foreach ($users as $item) {
            $user = User::create([
                'username' => $item['username'] ?? null,
                'name' => $item['name'] ?? ($item['nombre'] ?? ''),
                'last_name' => $item['last_name'] ?? ($item['apellido'] ?? ''),
                'email' => $item['email'] ?? null,
                'password' => Hash::make($item['password'] ?? 'Password123*'),
                'role' => $item['role'] ?? ($item['rol'] ?? 'student'),
                'photo_url' => $item['photo_url'] ?? null,
            ]);

            if (!empty($item['username'])) {
                $userMap[$item['username']] = $user;
            }

            if (!empty($item['email'])) {
                $userMap[$item['email']] = $user;
            }
        }

        foreach ($courses as $item) {
            $teacherRef = null;

            if (!empty($item['teacher_email']) && isset($userMap[$item['teacher_email']])) {
                $teacherRef = $userMap[$item['teacher_email']];
            } elseif (!empty($item['teacher_username']) && isset($userMap[$item['teacher_username']])) {
                $teacherRef = $userMap[$item['teacher_username']];
            }

            $studentIds = [];

            if (!empty($item['students']) && is_array($item['students'])) {
                foreach ($item['students'] as $studentKey) {
                    if (isset($userMap[$studentKey])) {
                        $studentIds[] = $userMap[$studentKey]->_id;
                    }
                }
            }

            $course = Course::create([
                'codigo_acceso' => $item['codigo_acceso'] ?? null,
                'titulo' => $item['titulo'] ?? ($item['title'] ?? ''),
                'descripcion' => $item['descripcion'] ?? ($item['description'] ?? ''),
                'profesor_id' => $teacherRef ? $teacherRef->_id : null,
                'students' => $studentIds,
            ]);

            if (!empty($item['codigo_acceso'])) {
                $courseMap[$item['codigo_acceso']] = $course;
            }

            if (!empty($item['titulo'])) {
                $courseMap[$item['titulo']] = $course;
            }
        }

        foreach ($tasks as $item) {
            $courseRef = null;

            if (!empty($item['codigo_curso']) && isset($courseMap[$item['codigo_curso']])) {
                $courseRef = $courseMap[$item['codigo_curso']];
            } elseif (!empty($item['curso_titulo']) && isset($courseMap[$item['curso_titulo']])) {
                $courseRef = $courseMap[$item['curso_titulo']];
            }

            Task::create([
                'titulo' => $item['titulo'] ?? ($item['title'] ?? ''),
                'descripcion' => $item['descripcion'] ?? ($item['description'] ?? ''),
                'fecha_publicacion' => $item['fecha_publicacion'] ?? now(),
                'fecha_entrega' => $item['fecha_entrega'] ?? now()->addDays(7),
                'archivos_adjuntos' => $item['archivos_adjuntos'] ?? [],
                'curso_id' => $courseRef ? $courseRef->_id : null,
            ]);
        }
    }
}
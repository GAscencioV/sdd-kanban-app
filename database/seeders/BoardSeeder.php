<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Kanban\Infrastructure\Boards\BoardModel;
use Kanban\Infrastructure\Boards\ColumnModel;
use Kanban\Infrastructure\Tasks\TaskModel;

class BoardSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiar tablas (orden inverso por FK)
        TaskModel::query()->delete();
        ColumnModel::query()->delete();
        BoardModel::query()->delete();

        $boards = ['Proyecto Laravel', 'Marketing Q4', 'Casa Renovación'];
        $columns = [
            ['name' => 'Por hacer', 'order' => 1],
            ['name' => 'En Progreso', 'order' => 2],
            ['name' => 'Terminado', 'order' => 3],
        ];

        $sampleTasks = [
            'Configurar CI/CD',
            'Diseñar Logo',
            'Refactorizar Auth',
            'Corregir Bug #404',
            'Actualizar dependencias',
            'Escribir documentación',
            'Revisar PRs',
            'Optimizar consultas SQL',
            'Crear tests unitarios',
            'Definir roadmap',
            'Reunión con cliente',
            'Deploy a producción'
        ];

        foreach ($boards as $boardName) {
            $boardId = Str::uuid()->toString();

            BoardModel::create([
                'id' => $boardId,
                'name' => $boardName,
            ]);

            foreach ($columns as $column) {
                $columnId = Str::uuid()->toString();

                ColumnModel::create([
                    'id' => $columnId,
                    'board_id' => $boardId,
                    'name' => $column['name'],
                    'order' => $column['order'],
                ]);

                // Crear 2-3 tareas por columna
                $tasksCount = rand(2, 3);
                $randomTasks = collect($sampleTasks)->random($tasksCount);
                $position = 1;

                foreach ($randomTasks as $content) {
                    TaskModel::create([
                        'id' => Str::uuid()->toString(),
                        'column_id' => $columnId,
                        'content' => $content,
                        'position' => $position++,
                    ]);
                }
            }
        }
    }
}

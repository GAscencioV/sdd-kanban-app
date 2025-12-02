<?php

namespace Kanban\Infrastructure\Tasks;

use Kanban\Domain\Tasks\Task;
use Kanban\Domain\Tasks\TaskRepository;

class EloquentTaskRepository implements TaskRepository
{
    public function save(Task $task): void
    {
        $data = TaskMapper::toEloquent($task);
        TaskModel::updateOrCreate(
            ['id' => $data['id']],
            $data
        );
    }

    public function findById(\Kanban\Domain\Tasks\ValueObjects\TaskId $id): ?Task
    {
        $model = TaskModel::find($id->value());
        if (!$model) {
            return null;
        }
        return TaskMapper::toDomain($model);
    }

    public function incrementPositions(string $columnId, int $fromPosition): void
    {
        TaskModel::where('column_id', $columnId)
            ->where('position', '>=', $fromPosition)
            ->increment('position');
    }
}

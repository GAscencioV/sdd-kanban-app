<?php

namespace Kanban\Infrastructure\Tasks;

use Kanban\Domain\Tasks\Task;
use Kanban\Domain\Tasks\ValueObjects\TaskId;

class TaskMapper
{
    public static function toDomain(TaskModel $model): Task
    {
        return new Task(
            new TaskId($model->id),
            $model->content,
            $model->position,
            $model->column_id
        );
    }

    public static function toEloquent(Task $task): array
    {
        return [
            'id' => $task->id()->value(),
            'content' => $task->content(),
            'position' => $task->position(),
            'column_id' => $task->columnId(),
        ];
    }
}

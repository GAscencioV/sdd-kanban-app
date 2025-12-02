<?php

namespace Kanban\Domain\Tasks;

use Kanban\Domain\Tasks\ValueObjects\TaskId;

interface TaskRepository
{
    public function save(Task $task): void;
    public function findById(TaskId $id): ?Task;
    public function incrementPositions(string $columnId, int $fromPosition): void;
}

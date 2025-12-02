<?php

namespace Kanban\Application\Tasks;

use Kanban\Domain\Tasks\TaskRepository;
use Kanban\Domain\Tasks\ValueObjects\TaskId;

class MoveTaskUseCase
{
    private TaskRepository $repository;

    public function __construct(TaskRepository $repository)
    {
        $this->repository = $repository;
    }

    public function execute(string $taskId, string $targetColumnId, int $newPosition): void
    {
        $task = $this->repository->findById(new TaskId($taskId));

        if (!$task) {
            // In a real app, throw TaskNotFoundException
            return;
        }

        // Shift other tasks in the target column to make space
        $this->repository->incrementPositions($targetColumnId, $newPosition);

        // Move the task
        $task->moveTo($targetColumnId, $newPosition);

        $this->repository->save($task);
    }
}

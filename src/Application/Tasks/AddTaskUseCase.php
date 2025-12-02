<?php

namespace Kanban\Application\Tasks;

use Illuminate\Support\Str;
use Kanban\Domain\Tasks\Task;
use Kanban\Domain\Tasks\TaskRepository;
use Kanban\Domain\Tasks\ValueObjects\TaskId;

class AddTaskUseCase
{
    private TaskRepository $repository;

    public function __construct(TaskRepository $repository)
    {
        $this->repository = $repository;
    }

    public function execute(string $columnId, string $content): void
    {
        $id = new TaskId(Str::uuid()->toString());

        // Simple default position for now as requested
        $position = 9999;

        $task = new Task(
            $id,
            $content,
            $position,
            $columnId
        );

        $this->repository->save($task);
    }
}

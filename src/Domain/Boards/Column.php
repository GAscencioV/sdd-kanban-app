<?php

namespace Kanban\Domain\Boards;

use JsonSerializable;
use Kanban\Domain\Boards\ValueObjects\ColumnId;

class Column implements JsonSerializable
{
    private ColumnId $id;
    private string $boardId;
    private string $name;
    private int $order;
    private array $tasks = [];

    public function __construct(ColumnId $id, string $boardId, string $name, int $order)
    {
        $this->id = $id;
        $this->boardId = $boardId;
        $this->name = $name;
        $this->order = $order;
    }

    public function id(): ColumnId
    {
        return $this->id;
    }

    public function boardId(): string
    {
        return $this->boardId;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function order(): int
    {
        return $this->order;
    }

    public function addTask(\Kanban\Domain\Tasks\Task $task): void
    {
        $this->tasks[] = $task;
    }

    /**
     * @return \Kanban\Domain\Tasks\Task[]
     */
    public function tasks(): array
    {
        return $this->tasks;
    }

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id->value(),
            'board_id' => $this->boardId,
            'name' => $this->name,
            'order' => $this->order,
            'tasks' => array_map(function ($task) {
                return $task instanceof JsonSerializable ? $task->jsonSerialize() : $task;
            }, $this->tasks)
        ];
    }
}

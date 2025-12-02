<?php

namespace Kanban\Domain\Tasks;

use JsonSerializable;
use Kanban\Domain\Tasks\ValueObjects\TaskId;

class Task implements JsonSerializable
{
    private TaskId $id;
    private string $content;
    private int $position;
    private string $columnId;

    public function __construct(TaskId $id, string $content, int $position, string $columnId)
    {
        $this->id = $id;
        $this->content = $content;
        $this->position = $position;
        $this->columnId = $columnId;
    }

    public function id(): TaskId
    {
        return $this->id;
    }

    public function content(): string
    {
        return $this->content;
    }

    public function position(): int
    {
        return $this->position;
    }

    public function columnId(): string
    {
        return $this->columnId;
    }

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id->value(),
            'content' => $this->content,
            'position' => $this->position,
            'column_id' => $this->columnId,
        ];
    }

    public function moveTo(string $columnId, int $position): void
    {
        $this->columnId = $columnId;
        $this->position = $position;
    }
}

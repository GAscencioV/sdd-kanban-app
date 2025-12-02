<?php

namespace Kanban\Domain\Tasks\ValueObjects;

use InvalidArgumentException;

class TaskId
{
    private string $id;

    public function __construct(string $id)
    {
        if (empty($id)) {
            throw new InvalidArgumentException("TaskId cannot be empty.");
        }
        $this->id = $id;
    }

    public function value(): string
    {
        return $this->id;
    }

    public function __toString(): string
    {
        return $this->id;
    }

    public function equals(TaskId $other): bool
    {
        return $this->id === $other->value();
    }
}

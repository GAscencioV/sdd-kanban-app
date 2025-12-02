<?php

namespace Kanban\Domain\Boards\ValueObjects;

use InvalidArgumentException;

class ColumnId
{
    private string $id;

    public function __construct(string $id)
    {
        if (empty($id)) {
            throw new InvalidArgumentException("ColumnId cannot be empty.");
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

    public function equals(ColumnId $other): bool
    {
        return $this->id === $other->value();
    }
}

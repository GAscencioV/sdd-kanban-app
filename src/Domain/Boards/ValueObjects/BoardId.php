<?php

namespace Kanban\Domain\Boards\ValueObjects;

use InvalidArgumentException;

class BoardId
{
    private string $id;

    public function __construct(string $id)
    {
        if (empty($id)) {
            throw new InvalidArgumentException("BoardId cannot be empty.");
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

    public function equals(BoardId $other): bool
    {
        return $this->id === $other->value();
    }
}

<?php

namespace Kanban\Domain\Boards;

use JsonSerializable;
use Kanban\Domain\Boards\ValueObjects\BoardId;

class Board implements JsonSerializable
{
    private BoardId $id;
    private string $name;
    private array $columns = [];

    public function __construct(BoardId $id, string $name)
    {
        $this->id = $id;
        $this->name = $name;
    }

    public function id(): BoardId
    {
        return $this->id;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function addColumn(Column $column): void
    {
        $this->columns[] = $column;
    }

    /**
     * @return Column[]
     */
    public function columns(): array
    {
        return $this->columns;
    }

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id->value(),
            'name' => $this->name,
            'columns' => array_map(fn($col) => $col->jsonSerialize(), $this->columns)
        ];
    }
}

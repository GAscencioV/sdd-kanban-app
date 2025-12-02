<?php

namespace Kanban\Infrastructure\Boards;

use Kanban\Domain\Boards\Column;
use Kanban\Domain\Boards\ColumnRepository;

class EloquentColumnRepository implements ColumnRepository
{
    public function save(Column $column): void
    {
        ColumnModel::updateOrCreate(
            ['id' => $column->id()->value()],
            [
                'board_id' => $column->boardId(),
                'name' => $column->name(),
                'order' => $column->order(),
            ]
        );
    }
}

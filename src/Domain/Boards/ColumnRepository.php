<?php

namespace Kanban\Domain\Boards;

interface ColumnRepository
{
    public function save(Column $column): void;
}

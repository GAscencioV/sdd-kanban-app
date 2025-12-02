<?php

namespace Kanban\Domain\Boards;

interface BoardRepository
{
    public function save(Board $board): void;
    public function findAll(): array;
    public function findById(ValueObjects\BoardId $id): ?Board;
}

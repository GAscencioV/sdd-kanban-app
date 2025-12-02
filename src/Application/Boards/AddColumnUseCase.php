<?php

namespace Kanban\Application\Boards;

use Illuminate\Support\Str;
use Kanban\Domain\Boards\Column;
use Kanban\Domain\Boards\ColumnRepository;
use Kanban\Domain\Boards\ValueObjects\ColumnId;

class AddColumnUseCase
{
    private ColumnRepository $repository;

    public function __construct(ColumnRepository $repository)
    {
        $this->repository = $repository;
    }

    public function execute(string $boardId, string $name, int $order): void
    {
        $column = new Column(
            new ColumnId(Str::uuid()->toString()),
            $boardId,
            $name,
            $order
        );

        $this->repository->save($column);
    }
}

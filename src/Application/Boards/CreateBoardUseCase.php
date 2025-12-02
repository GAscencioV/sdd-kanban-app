<?php

namespace Kanban\Application\Boards;

use Kanban\Domain\Boards\Board;
use Kanban\Domain\Boards\BoardRepository;
use Kanban\Domain\Boards\Column;
use Kanban\Domain\Boards\ColumnRepository;
use Kanban\Domain\Boards\ValueObjects\BoardId;
use Kanban\Domain\Boards\ValueObjects\ColumnId;
use Illuminate\Support\Str;

class CreateBoardUseCase
{
    private BoardRepository $boardRepository;
    private ColumnRepository $columnRepository;

    public function __construct(BoardRepository $boardRepository, ColumnRepository $columnRepository)
    {
        $this->boardRepository = $boardRepository;
        $this->columnRepository = $columnRepository;
    }

    public function execute(string $name): void
    {
        $boardId = new BoardId(Str::uuid()->toString());
        $board = new Board($boardId, $name);
        $this->boardRepository->save($board);

        // Default Columns
        $defaultColumns = [
            ['name' => 'Por hacer', 'order' => 1],
            ['name' => 'En Progreso', 'order' => 2],
            ['name' => 'Terminado', 'order' => 3],
        ];

        foreach ($defaultColumns as $colData) {
            $column = new Column(
                new ColumnId(Str::uuid()->toString()),
                $boardId->value(),
                $colData['name'],
                $colData['order']
            );
            $this->columnRepository->save($column);
        }
    }
}

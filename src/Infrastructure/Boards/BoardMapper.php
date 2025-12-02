<?php

namespace Kanban\Infrastructure\Boards;

use Kanban\Domain\Boards\Board;
use Kanban\Domain\Boards\Column;
use Kanban\Domain\Boards\ValueObjects\BoardId;
use Kanban\Domain\Boards\ValueObjects\ColumnId;
use Kanban\Infrastructure\Tasks\TaskMapper;

class BoardMapper
{
    public static function toEloquent(Board $board): array
    {
        return [
            'id' => $board->id()->value(),
            'name' => $board->name(),
        ];
    }

    public static function toDomain(BoardModel $model): Board
    {
        $board = new Board(
            new BoardId($model->id),
            $model->name
        );

        if ($model->relationLoaded('columns')) {
            foreach ($model->columns as $columnModel) {
                $column = new Column(
                    new ColumnId($columnModel->id),
                    $columnModel->board_id,
                    $columnModel->name,
                    $columnModel->order
                );

                if ($columnModel->relationLoaded('tasks')) {
                    foreach ($columnModel->tasks as $taskModel) {
                        $column->addTask(TaskMapper::toDomain($taskModel));
                    }
                }

                $board->addColumn($column);
            }
        }

        return $board;
    }
}

<?php

namespace Kanban\Infrastructure\Boards;

use Kanban\Domain\Boards\Board;
use Kanban\Domain\Boards\BoardRepository;
use Kanban\Domain\Boards\ValueObjects\BoardId;

class EloquentBoardRepository implements BoardRepository
{
    public function save(Board $board): void
    {
        $data = BoardMapper::toEloquent($board);
        BoardModel::updateOrCreate(
            ['id' => $data['id']],
            $data
        );
    }

    public function findAll(): array
    {
        return BoardModel::all()
            ->map(fn(BoardModel $model) => BoardMapper::toDomain($model))
            ->toArray();
    }

    public function findById(BoardId $id): ?Board
    {
        $model = BoardModel::with([
            'columns' => function ($query) {
                $query->orderBy('order', 'asc');
            },
            'columns.tasks' => function ($query) {
                $query->orderBy('position', 'asc');
            }
        ])->find($id->value());

        if (!$model) {
            return null;
        }

        return BoardMapper::toDomain($model);
    }
}

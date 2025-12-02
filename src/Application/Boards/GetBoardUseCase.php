<?php

namespace Kanban\Application\Boards;

use Kanban\Domain\Boards\Board;
use Kanban\Domain\Boards\BoardRepository;
use Kanban\Domain\Boards\Exceptions\BoardNotFoundException;
use Kanban\Domain\Boards\ValueObjects\BoardId;

class GetBoardUseCase
{
    private BoardRepository $repository;

    public function __construct(BoardRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * @throws BoardNotFoundException
     */
    public function execute(string $boardId): Board
    {
        $id = new BoardId($boardId);
        $board = $this->repository->findById($id);

        if ($board === null) {
            throw new BoardNotFoundException($boardId);
        }

        return $board;
    }
}

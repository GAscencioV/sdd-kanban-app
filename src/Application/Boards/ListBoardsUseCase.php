<?php

namespace Kanban\Application\Boards;

use Kanban\Domain\Boards\BoardRepository;

class ListBoardsUseCase
{
    private BoardRepository $repository;

    public function __construct(BoardRepository $repository)
    {
        $this->repository = $repository;
    }

    public function execute(): array
    {
        return $this->repository->findAll();
    }
}

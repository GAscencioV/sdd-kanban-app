<?php

namespace Kanban\Domain\Boards\Exceptions;

use Exception;

class BoardNotFoundException extends Exception
{
    public function __construct(string $boardId)
    {
        parent::__construct("Board with ID <$boardId> not found.");
    }
}

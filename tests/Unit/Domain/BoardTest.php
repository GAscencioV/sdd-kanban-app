<?php

namespace Tests\Unit\Domain;

use Kanban\Domain\Boards\Board;
use Kanban\Domain\Boards\ValueObjects\BoardId;
use PHPUnit\Framework\TestCase;

class BoardTest extends TestCase
{
    public function test_it_can_be_instantiated_with_id_and_name(): void
    {
        $idString = '550e8400-e29b-41d4-a716-446655440000';
        $boardId = new BoardId($idString);
        $name = 'My First Board';

        $board = new Board($boardId, $name);

        $this->assertInstanceOf(Board::class, $board);
        $this->assertTrue($board->id()->equals($boardId));
        $this->assertEquals($idString, $board->id()->value());
        $this->assertEquals($name, $board->name());
    }
}

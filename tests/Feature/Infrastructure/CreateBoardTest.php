<?php

namespace Tests\Feature\Infrastructure;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Kanban\Application\Boards\CreateBoardUseCase;
use Kanban\Infrastructure\Boards\EloquentBoardRepository;
use Tests\TestCase;

class CreateBoardTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_persists_board_to_database_via_use_case(): void
    {
        // Arrange
        $repository = new EloquentBoardRepository();
        $useCase = new CreateBoardUseCase($repository);
        $boardName = 'Mi Tablero de Prueba';

        // Act
        $useCase->execute($boardName);

        // Assert
        $this->assertDatabaseHas('boards', [
            'name' => $boardName,
        ]);
    }
}

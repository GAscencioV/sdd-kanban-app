<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kanban\Application\Boards\CreateBoardUseCase;
use Inertia\Inertia;

class BoardController extends Controller
{
    private CreateBoardUseCase $createBoardUseCase;
    private \Kanban\Application\Boards\ListBoardsUseCase $listBoardsUseCase;
    private \Kanban\Application\Boards\GetBoardUseCase $getBoardUseCase;

    public function __construct(
        CreateBoardUseCase $createBoardUseCase,
        \Kanban\Application\Boards\ListBoardsUseCase $listBoardsUseCase,
        \Kanban\Application\Boards\GetBoardUseCase $getBoardUseCase
    ) {
        $this->createBoardUseCase = $createBoardUseCase;
        $this->listBoardsUseCase = $listBoardsUseCase;
        $this->getBoardUseCase = $getBoardUseCase;
    }

    public function index()
    {
        $boards = $this->listBoardsUseCase->execute();

        // Map entities to simple arrays for Inertia
        $boardsData = array_map(fn($board) => [
            'id' => $board->id()->value(),
            'name' => $board->name(),
        ], $boards);

        return Inertia::render('Boards/Index', [
            'boards' => $boardsData,
        ]);
    }

    public function show(string $id)
    {
        $board = $this->getBoardUseCase->execute($id);

        return Inertia::render('Boards/Show', [
            'board' => $board,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $this->createBoardUseCase->execute($request->input('name'));

        return to_route('boards.index');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kanban\Application\Tasks\AddTaskUseCase;

class TaskController extends Controller
{
    private AddTaskUseCase $addTaskUseCase;
    private \Kanban\Application\Tasks\MoveTaskUseCase $moveTaskUseCase;

    public function __construct(
        AddTaskUseCase $addTaskUseCase,
        \Kanban\Application\Tasks\MoveTaskUseCase $moveTaskUseCase
    ) {
        $this->addTaskUseCase = $addTaskUseCase;
        $this->moveTaskUseCase = $moveTaskUseCase;
    }

    public function store(Request $request)
    {
        $request->validate([
            'column_id' => 'required|string',
            'content' => 'required|string',
        ]);

        $this->addTaskUseCase->execute(
            $request->input('column_id'),
            $request->input('content')
        );

        return redirect()->back();
    }

    public function move(Request $request, string $id)
    {
        $request->validate([
            'column_id' => 'required|string',
            'position' => 'required|integer',
        ]);

        $this->moveTaskUseCase->execute(
            $id,
            $request->input('column_id'),
            $request->input('position')
        );

        return redirect()->back(303);
    }
}

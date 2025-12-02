<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kanban\Application\Boards\AddColumnUseCase;

class ColumnController extends Controller
{
    private AddColumnUseCase $addColumnUseCase;

    public function __construct(AddColumnUseCase $addColumnUseCase)
    {
        $this->addColumnUseCase = $addColumnUseCase;
    }

    public function store(Request $request)
    {
        $request->validate([
            'board_id' => 'required|string',
            'name' => 'required|string',
            'order' => 'required|integer',
        ]);

        $this->addColumnUseCase->execute(
            $request->input('board_id'),
            $request->input('name'),
            $request->input('order')
        );

        return redirect()->back(303);
    }
}

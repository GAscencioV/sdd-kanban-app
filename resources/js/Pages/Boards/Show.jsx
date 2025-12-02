import React, { useState, useEffect } from 'react';
import { Head, Link, router } from '@inertiajs/react';
import { DragDropContext } from '@hello-pangea/dnd';
import BoardColumn from '@/Components/Board/BoardColumn';

export default function Show({ board }) {
    const [boardData, setBoardData] = useState(board);

    useEffect(() => {
        setBoardData(board);
    }, [board]);

    const onDragEnd = (result) => {
        const { destination, source, draggableId } = result;

        if (!destination) {
            return;
        }

        if (
            destination.droppableId === source.droppableId &&
            destination.index === source.index
        ) {
            return;
        }

        const startColumn = boardData.columns.find(col => col.id === source.droppableId);
        const finishColumn = boardData.columns.find(col => col.id === destination.droppableId);

        if (startColumn === finishColumn) {
            const newTasks = Array.from(startColumn.tasks);
            const [reorderedTask] = newTasks.splice(source.index, 1);
            newTasks.splice(destination.index, 0, reorderedTask);

            const newColumn = {
                ...startColumn,
                tasks: newTasks,
            };

            const newColumns = boardData.columns.map(col =>
                col.id === newColumn.id ? newColumn : col
            );

            setBoardData({
                ...boardData,
                columns: newColumns,
            });
            return;
        }

        // Moving from one list to another
        const startTasks = Array.from(startColumn.tasks);
        const [movedTask] = startTasks.splice(source.index, 1);
        const newStart = {
            ...startColumn,
            tasks: startTasks,
        };

        const finishTasks = Array.from(finishColumn.tasks || []);
        finishTasks.splice(destination.index, 0, movedTask);
        const newFinish = {
            ...finishColumn,
            tasks: finishTasks,
        };

        const newColumns = boardData.columns.map(col => {
            if (col.id === newStart.id) return newStart;
            if (col.id === newFinish.id) return newFinish;
            return col;
        });

        setBoardData({
            ...boardData,
            columns: newColumns,
        });

        // Persist changes
        const destinationColumnId = destination.droppableId;
        const newPosition = destination.index + 1; // 1-based index for DB

        router.put(`/tasks/${draggableId}/move`, {
            column_id: destinationColumnId,
            position: newPosition,
        }, {
            preserveScroll: true,
            preserveState: true,
        });
    };

    return (
        <div className="h-screen flex flex-col bg-blue-50">
            <Head title={boardData.name} />

            {/* Header */}
            <header className="bg-white shadow-sm px-6 py-4 flex justify-between items-center z-10">
                <div className="flex items-center gap-4">
                    <Link
                        href="/boards"
                        className="text-gray-500 hover:text-gray-700 font-bold text-xl"
                    >
                        &larr;
                    </Link>
                    <h1 className="text-2xl font-bold text-gray-800">{boardData.name}</h1>
                </div>
                <div>
                    {/* Placeholder for future actions */}
                </div>
            </header>

            {/* Board Canvas */}
            <main className="flex-1 overflow-x-auto overflow-y-hidden">
                <DragDropContext onDragEnd={onDragEnd}>
                    <div className="h-full p-6 flex items-start gap-6">
                        {boardData.columns.length > 0 ? (
                            boardData.columns.map((column) => (
                                <BoardColumn key={column.id} column={column} />
                            ))
                        ) : (
                            <div className="flex flex-col items-center justify-center w-full h-64 text-gray-500">
                                <p className="mb-4 text-lg">Este tablero no tiene columnas aún.</p>
                                <button className="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition-colors shadow-sm">
                                    Agregar Columna
                                </button>
                            </div>
                        )}

                        {/* Add Column Placeholder (always visible if there are columns) */}
                        {boardData.columns.length > 0 && (
                            <div className="w-80 flex-shrink-0">
                                <button
                                    onClick={() => {
                                        const name = window.prompt('Nombre de la nueva columna:');
                                        if (name) {
                                            router.post('/columns', {
                                                board_id: boardData.id,
                                                name: name,
                                                order: boardData.columns.length + 1,
                                            });
                                        }
                                    }}
                                    className="w-full bg-white/50 hover:bg-white/80 text-gray-600 font-semibold py-3 rounded-lg border-2 border-dashed border-gray-300 hover:border-gray-400 transition-all"
                                >
                                    + Agregar Columna
                                </button>
                            </div>
                        )}
                    </div>
                </DragDropContext>
            </main>
        </div>
    );
}

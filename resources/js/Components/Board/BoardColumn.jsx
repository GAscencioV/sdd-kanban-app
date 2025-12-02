import React, { useState } from 'react';
import { useForm } from '@inertiajs/react';
import { Droppable } from '@hello-pangea/dnd';
import TaskCard from './TaskCard';

export default function BoardColumn({ column }) {
    const [isAdding, setIsAdding] = useState(false);
    const { data, setData, post, processing, reset, errors } = useForm({
        column_id: column.id,
        content: '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        post('/tasks', {
            onSuccess: () => {
                reset();
                setIsAdding(false);
            },
        });
    };

    return (
        <div className="w-80 flex-shrink-0 bg-gray-100 rounded-lg shadow-sm max-h-full flex flex-col">
            {/* Column Header */}
            <div className="p-3 font-semibold text-gray-700 border-b border-gray-200 flex justify-between items-center">
                <span>{column.name}</span>
                <span className="text-xs text-gray-400 bg-gray-200 px-2 py-0.5 rounded-full">
                    {column.tasks ? column.tasks.length : 0}
                </span>
            </div>

            {/* Tasks List */}
            <Droppable droppableId={column.id}>
                {(provided) => (
                    <div
                        {...provided.droppableProps}
                        ref={provided.innerRef}
                        className="p-3 flex-1 overflow-y-auto min-h-[100px] custom-scrollbar"
                    >
                        {column.tasks && column.tasks.length > 0 ? (
                            column.tasks.map((task, index) => (
                                <TaskCard key={task.id} task={task} index={index} />
                            ))
                        ) : (
                            column.tasks?.length === 0 && (
                                <div className="text-center text-gray-400 text-sm py-4 italic">
                                    No tasks
                                </div>
                            )
                        )}
                        {provided.placeholder}
                    </div>
                )}
            </Droppable>

            {/* Add Task Footer */}
            <div className="p-3 border-t border-gray-200">
                {isAdding ? (
                    <form onSubmit={handleSubmit} className="bg-white p-2 rounded shadow-sm">
                        <textarea
                            value={data.content}
                            onChange={(e) => setData('content', e.target.value)}
                            placeholder="Enter task content..."
                            className="w-full text-sm border-gray-300 rounded focus:border-indigo-500 focus:ring-indigo-500 mb-2 resize-none"
                            rows="2"
                            autoFocus
                        />
                        <div className="flex justify-end gap-2">
                            <button
                                type="button"
                                onClick={() => {
                                    setIsAdding(false);
                                    reset();
                                }}
                                className="text-xs text-gray-500 hover:text-gray-700 px-2 py-1"
                            >
                                Cancel
                            </button>
                            <button
                                type="submit"
                                disabled={processing}
                                className="bg-indigo-600 text-white text-xs px-3 py-1 rounded hover:bg-indigo-700 disabled:opacity-50"
                            >
                                Add
                            </button>
                        </div>
                    </form>
                ) : (
                    <button
                        onClick={() => setIsAdding(true)}
                        className="w-full flex items-center gap-2 text-gray-500 hover:text-gray-700 hover:bg-gray-200 p-2 rounded transition-colors text-sm font-medium"
                    >
                        <span className="text-lg">+</span> Add a card
                    </button>
                )}
            </div>
        </div>
    );
}

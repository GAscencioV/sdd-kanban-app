import React from 'react';
import { Draggable } from '@hello-pangea/dnd';

export default function TaskCard({ task, index }) {
    return (
        <Draggable draggableId={task.id} index={index}>
            {(provided, snapshot) => (
                <div
                    ref={provided.innerRef}
                    {...provided.draggableProps}
                    {...provided.dragHandleProps}
                    className={`bg-white p-3 rounded-md shadow-sm mb-2 border border-gray-200 transition-shadow cursor-grab active:cursor-grabbing ${snapshot.isDragging ? 'shadow-lg ring-2 ring-indigo-500 rotate-2' : 'hover:shadow-md'
                        }`}
                    style={{
                        ...provided.draggableProps.style,
                    }}
                >
                    <p className="text-gray-700 text-sm">{task.content}</p>
                </div>
            )}
        </Draggable>
    );
}

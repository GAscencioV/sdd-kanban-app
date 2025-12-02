import React from 'react';
import { useForm, Head, Link } from '@inertiajs/react';

export default function Index({ boards }) {
    const { data, setData, post, processing, reset, errors } = useForm({
        name: '',
    });

    const submit = (e) => {
        e.preventDefault();
        post('/boards', {
            onSuccess: () => reset(),
        });
    };

    return (
        <div className="min-h-screen bg-gray-100 p-8">
            <Head title="Tableros Kanban" />

            <div className="max-w-4xl mx-auto">
                <h1 className="text-3xl font-bold text-gray-800 mb-8">Tableros Kanban</h1>

                {/* Formulario de Creación */}
                <div className="bg-white p-6 rounded-lg shadow-md mb-8">
                    <h2 className="text-xl font-semibold mb-4 text-gray-700">Crear Nuevo Tablero</h2>
                    <form onSubmit={submit} className="flex gap-4 items-start">
                        <div className="flex-1">
                            <input
                                type="text"
                                value={data.name}
                                onChange={(e) => setData('name', e.target.value)}
                                placeholder="Nombre del tablero..."
                                className="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2 border"
                            />
                            {errors.name && (
                                <div className="text-red-500 text-sm mt-1">{errors.name}</div>
                            )}
                        </div>
                        <button
                            type="submit"
                            disabled={processing}
                            className="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-50 transition-colors"
                        >
                            {processing ? 'Creando...' : 'Crear'}
                        </button>
                    </form>
                </div>

                {/* Lista de Tableros */}
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    {boards.length > 0 ? (
                        boards.map((board) => (
                            <Link
                                key={board.id}
                                href={`/boards/${board.id}`}
                                className="block bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow cursor-pointer border-l-4 border-indigo-500"
                            >
                                <h3 className="text-xl font-bold text-gray-800 truncate">
                                    {board.name}
                                </h3>
                                <p className="text-gray-500 text-sm mt-2">
                                    ID: <span className="font-mono text-xs">{board.id}</span>
                                </p>
                            </Link>
                        ))
                    ) : (
                        <div className="col-span-full text-center py-12 text-gray-500 bg-white rounded-lg border-2 border-dashed border-gray-300">
                            No hay tableros creados aún. ¡Crea el primero!
                        </div>
                    )}
                </div>
            </div>
        </div>
    );
}

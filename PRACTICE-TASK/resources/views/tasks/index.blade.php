@extends('layouts.app')

@section('content')
    <h1>Lista de tareas</h1>

    @if($tasks->isEmpty())
        <p>No hay tareas. <a href="{{ route('tasks.create') }}">Crea la primera</a>.</p>
    @else
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Estado</th>
                    <th>Fecha límite</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tasks as $task)
                    <tr>
                        <td>{{ $task->title }}</td>
                        <td>
                            @if($task->is_done)
                                <span class="badge bg-success">Completada</span>
                            @else
                                <span class="badge bg-warning text-dark">Pendiente</span>
                            @endif
                        </td>
                        <td>{{ $task->due_date ? $task->due_date->format('Y-m-d') : '-' }}</td>
                        <td style="white-space: nowrap;">
                            <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-primary">Editar</a>
                            <a href="{{ route('tasks.show', $task->id) }}" class="btn btn-info btn-sm">Ver</a>

                            <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('¿Eliminar esta tarea?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection

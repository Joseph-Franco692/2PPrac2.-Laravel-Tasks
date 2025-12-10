@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detalles de la Tarea</h1>

    <p><strong>Título:</strong> {{ $task->title }}</p>

    <p><strong>Descripción:</strong><br>
        {{ $task->description ?? 'Sin descripción' }}
    </p>

    <p><strong>Fecha límite:</strong> 
        {{ $task->due_date ? $task->due_date : 'No establecida' }}
    </p>

    <p><strong>Estado:</strong> 
        {{ $task->is_done ? 'Completada' : 'Pendiente' }}
    </p>

    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Volver</a>
    <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-warning">Editar</a>
</div>
@endsection

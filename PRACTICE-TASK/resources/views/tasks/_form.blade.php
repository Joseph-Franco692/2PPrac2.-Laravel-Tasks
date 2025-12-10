{{-- $task variable opcional: en create no existe, en edit sí --}}
@php
    $isEdit = isset($task);
@endphp

<form method="POST" action="{{ $isEdit ? route('tasks.update', $task) : route('tasks.store') }}">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    {{-- Título --}}
    <div class="mb-3">
        <label for="title" class="form-label">Título</label>
        <input type="text" name="title" id="title" class="form-control" 
               value="{{ old('title', $isEdit ? $task->title : '') }}" required>
        @error('title')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    {{-- Descripción --}}
    <div class="mb-3">
        <label for="description" class="form-label">Descripción (opcional)</label>
        <textarea name="description" id="description" class="form-control" rows="3">{{ old('description', $isEdit ? $task->description : '') }}</textarea>
        @error('description')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    {{-- Fecha límite --}}
    <div class="mb-3">
        <label for="due_date" class="form-label">Fecha límite (opcional)</label>
        <input type="date" name="due_date" id="due_date" class="form-control"
               value="{{ old('due_date', $isEdit && $task->due_date ? $task->due_date->format('Y-m-d') : '') }}">
        @error('due_date')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    {{-- Checkbox is_done --}}
    <div class="mb-3 form-check">
        <input type="hidden" name="is_done" value="0">
        <input type="checkbox" class="form-check-input" name="is_done" id="is_done" value="1"
            {{ old('is_done', $isEdit ? $task->is_done : false) ? 'checked' : '' }}>
        <label class="form-check-label" for="is_done">Marcar como completada</label>
    </div>

    <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Actualizar' : 'Crear' }}</button>
    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancelar</a>
</form>

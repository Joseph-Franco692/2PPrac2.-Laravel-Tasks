<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = Task::orderBy('created_at', 'desc')->get();
        return view('tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validación básica
        $validated = $request->validate([
            'title' => 'required|string|min:3',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'is_done' => 'nullable|in:0,1',
        ]);

        // Convertir el valor del checkbox a booleano
        $validated['is_done'] = (bool) $request->input('is_done', 0);

        // Crear la tarea
        Task::create($validated);

        return redirect()->route('tasks.index')
            ->with('success', 'Tarea creada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        return view('tasks.show', compact('task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => 'required|string|min:3',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'is_done' => 'nullable|in:0,1',
        ]);

        // Convertir el valor del checkbox a booleano
        $validated['is_done'] = (bool) $request->input('is_done', 0);

        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'is_done' => $validated['is_done'],
        ]);

        return redirect()->route('tasks.index')
            ->with('success', 'Tarea actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Tarea eliminada correctamente.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $task = Task:: orderBy('completo')
        ->orderBy('due_date')
        ->orderBy('prioridade','descricao')
        ->paginate(10);

    return view('task.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('task.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descricao'=>'nullable|string',
            'due_date' => 'nullable|date',
            'prioridade'=>'required|integer|between:1,3'
        ]);

        Task::create($validated);

        return redirect()->route('tasks.index')
                        ->with('success', 'tarefa criada');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('tasks.show', compact('task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('tasks.edit', compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'priority' => 'required|integer|between:1,3',
            'completed' => 'boolean'
        ]);

        $task->update($validated);

         return redirect()->route('tasks.index')
                         ->with('success', 'Tarefa atualizada com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();

        return back()->with('success','tarefa concluida');
    }

    public function complete(Task $task)
    {
        $task->update(['completed' => true]);

        return back()->with('success', 'Tarefa marcada como concluída!');
    }

     public function pending(Task $task)
    {
        $task->update(['completed' => false]);

        return back()->with('success', 'Tarefa marcada como pendente!');
    }
}

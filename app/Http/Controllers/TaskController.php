<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::orderBy('completo')
            ->orderBy('data_vencimento')
            ->orderBy('prioridade', 'desc')
            ->paginate(10);
        
        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'data_vencimento' => 'nullable|date|after_or_equal:today',
            'prioridade' => 'required|integer|between:1,3'
        ]);

        Task::create($validated);

        return redirect()->route('tasks.index')
                         ->with('success', 'Tarefa criada com sucesso!');
    }

    public function show(Task $task)
    {
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'data_vencimento' => 'nullable|date|after_or_equal:today',
            'prioridade' => 'required|integer|between:1,3',
            'completo' => 'boolean'
        ]);

        $task->update($validated);

        return redirect()->route('tasks.index')
                         ->with('success', 'Tarefa atualizada com sucesso!');
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index')
                         ->with('success', 'Tarefa excluída com sucesso!');
    }

    public function concluir(Task $task)
    {
        $task->update(['completo' => true]);

        return back()->with('success', 'Tarefa marcada como concluída!');
    }

    public function pendente(Task $task)
    {
        $task->update(['completo' => false]);

        return back()->with('success', 'Tarefa marcada como pendente!');
    }
}
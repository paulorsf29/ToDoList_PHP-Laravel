@extends('layouts.app')

@section('title', 'Minhas Tarefas')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Minhas Tarefas</h5>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nova Tarefa
        </a>
    </div>
    
    <div class="card-body">
        @if($tasks->isEmpty())
            <div class="alert alert-info">
                Nenhuma tarefa cadastrada. Crie sua primeira tarefa!
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Status</th>
                            <th>Título</th>
                            <th>Prioridade</th>
                            <th>Vencimento</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tasks as $task)
                        <tr class="{{ $task->completo ? 'table-success' : '' }}">
                            <td>
                                @if($task->completo)
                                    <span class="badge bg-success">
                                        <i class="fas fa-check"></i> Concluída
                                    </span>
                                @elseif($task->data_vencimento && $task->data_vencimento->isPast())
                                    <span class="badge bg-danger">
                                        <i class="fas fa-exclamation-triangle"></i> Atrasada
                                    </span>
                                @else
                                    <span class="badge bg-warning">
                                        <i class="fas fa-clock"></i> Pendente
                                    </span>
                                @endif
                            </td>
                            <td>{{ $task->titulo }}</td>
                            <td>
                                @php
                                    $priorityColors = [
                                        1 => 'success',
                                        2 => 'warning', 
                                        3 => 'danger'
                                    ];
                                    $priorityLabels = [
                                        1 => 'Baixa',
                                        2 => 'Média',
                                        3 => 'Alta'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $priorityColors[$task->prioridade] }}">
                                    {{ $priorityLabels[$task->prioridade] }}
                                </span>
                            </td>
                            <td>
                                {{ $task->data_vencimento ? $task->data_vencimento->format('d/m/Y') : '-' }}
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    @if(!$task->completo)
                                        <form action="{{ route('tasks.concluir', $task) }}" 
                                              method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('tasks.pendente', $task) }}" 
                                              method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-warning btn-sm">
                                                <i class="fas fa-undo"></i>
                                            </button>
                                        </form>
                                    @endif
                                    
                                    <a href="{{ route('tasks.show', $task) }}" 
                                       class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    <a href="{{ route('tasks.edit', $task) }}" 
                                       class="btn btn-primary btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    <form action="{{ route('tasks.destroy', $task) }}" 
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Tem certeza que deseja excluir esta tarefa?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            {{ $tasks->links() }}
        @endif
    </div>
</div>
@endsection
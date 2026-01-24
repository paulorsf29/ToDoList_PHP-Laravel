@extends('layouts.app')

@section('title', $task->titulo)

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Detalhes da Tarefa</h5>
        <div>
            <span class="badge bg-{{ $task->completo ? 'success' : 'warning' }}">
                {{ $task->completo ? 'Concluída' : 'Pendente' }}
            </span>
        </div>
    </div>
    
    <div class="card-body">
        <div class="row">
            <div class="col-md-8">
                <h4>{{ $task->titulo }}</h4>
                
                @if($task->descricao)
                    <div class="mt-4">
                        <h6>Descrição:</h6>
                        <p class="text-muted">{{ $task->descricao }}</p>
                    </div>
                @endif
                
                <div class="mt-4">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Prioridade:</h6>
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
                        </div>
                        
                        <div class="col-md-6">
                            <h6>Data de Vencimento:</h6>
                            <p>
                                @if($task->data_vencimento)
                                    {{ $task->data_vencimento->format('d/m/Y') }}
                                    @if($task->data_vencimento->isPast() && !$task->completo)
                                        <span class="badge bg-danger ms-2">Atrasada</span>
                                    @endif
                                @else
                                    <span class="text-muted">Não definida</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <h6>Datas:</h6>
                    <p>
                        <small class="text-muted">
                            Criada em: {{ $task->created_at->format('d/m/Y H:i') }}<br>
                            Última atualização: {{ $task->updated_at->format('d/m/Y H:i') }}
                        </small>
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card-footer d-flex justify-content-between">
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Voltar para lista
        </a>
        
        <div class="btn-group">
            @if(!$task->completo)
                <form action="{{ route('tasks.concluir', $task) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check"></i> Marcar como Concluída
                    </button>
                </form>
            @else
                <form action="{{ route('tasks.pendente', $task) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-undo"></i> Marcar como Pendente
                    </button>
                </form>
            @endif
            
            <a href="{{ route('tasks.edit', $task) }}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Editar
            </a>
            
            <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('Tem certeza que deseja excluir esta tarefa?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Excluir
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
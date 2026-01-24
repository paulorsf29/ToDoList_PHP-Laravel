@extends('layouts.app')

@section('title', 'Editar Tarefa')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Editar Tarefa</h5>
    </div>
    
    <div class="card-body">
        <form action="{{ route('tasks.update', $task) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="titulo" class="form-label">Título *</label>
                <input type="text" class="form-control @error('titulo') is-invalid @enderror" 
                       id="titulo" name="titulo" value="{{ old('titulo', $task->titulo) }}" required>
                @error('titulo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="descricao" class="form-label">Descrição</label>
                <textarea class="form-control @error('descricao') is-invalid @enderror" 
                          id="descricao" name="descricao" rows="3">{{ old('descricao', $task->descricao) }}</textarea>
                @error('descricao')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="data_vencimento" class="form-label">Data de Vencimento</label>
                    <input type="date" class="form-control @error('data_vencimento') is-invalid @enderror" 
                           id="data_vencimento" name="data_vencimento" 
                           value="{{ old('data_vencimento', $task->data_vencimento ? $task->data_vencimento->format('Y-m-d') : '') }}">
                    @error('data_vencimento')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="prioridade" class="form-label">Prioridade *</label>
                    <select class="form-select @error('prioridade') is-invalid @enderror" 
                            id="prioridade" name="prioridade" required>
                        <option value="1" {{ old('prioridade', $task->prioridade) == 1 ? 'selected' : '' }}>Baixa</option>
                        <option value="2" {{ old('prioridade', $task->prioridade) == 2 ? 'selected' : '' }}>Média</option>
                        <option value="3" {{ old('prioridade', $task->prioridade) == 3 ? 'selected' : '' }}>Alta</option>
                    </select>
                    @error('prioridade')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" 
                       id="completo" name="completo" value="1"
                       {{ old('completo', $task->completo) ? 'checked' : '' }}>
                <label class="form-check-label" for="completo">
                    Tarefa concluída
                </label>
            </div>
            
            <div class="d-flex justify-content-between">
                <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Voltar
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Atualizar Tarefa
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
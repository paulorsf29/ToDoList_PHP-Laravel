@extends('layouts.app')

@section('title', 'Nova Tarefa')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Nova Tarefa</h5>
    </div>
    
    <div class="card-body">
        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="title" class="form-label">Título *</label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                       id="title" name="title" value="{{ old('title') }}" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Descrição</label>
                <textarea class="form-control @error('description') is-invalid @enderror" 
                          id="description" name="description" rows="3">{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="due_date" class="form-label">Data de Vencimento</label>
                    <input type="date" class="form-control @error('due_date') is-invalid @enderror" 
                           id="due_date" name="due_date" value="{{ old('due_date') }}">
                    @error('due_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="priority" class="form-label">Prioridade *</label>
                    <select class="form-select @error('priority') is-invalid @enderror" 
                            id="priority" name="priority" required>
                        <option value="1" {{ old('priority', 1) == 1 ? 'selected' : '' }}>Baixa</option>
                        <option value="2" {{ old('priority') == 2 ? 'selected' : '' }}>Média</option>
                        <option value="3" {{ old('priority') == 3 ? 'selected' : '' }}>Alta</option>
                    </select>
                    @error('priority')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="d-flex justify-content-between">
                <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Voltar
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Salvar Tarefa
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
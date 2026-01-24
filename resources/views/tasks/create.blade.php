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
                <label for="titulo" class="form-label">Título *</label>
                <input type="text" class="form-control @error('titulo') is-invalid @enderror" 
                       id="titulo" name="titulo" value="{{ old('titulo') }}" required>
                @error('titulo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="descricao" class="form-label">Descrição</label>
                <textarea class="form-control @error('descricao') is-invalid @enderror" 
                          id="descricao" name="descricao" rows="3">{{ old('descricao') }}</textarea>
                @error('descricao')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="data_vencimento" class="form-label">Data de Vencimento</label>
                    <input type="date" class="form-control @error('data_vencimento') is-invalid @enderror" 
                           id="data_vencimento" name="data_vencimento" 
                           value="{{ old('data_vencimento') }}">
                    @error('data_vencimento')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="prioridade" class="form-label">Prioridade *</label>
                    <select class="form-select @error('prioridade') is-invalid @enderror" 
                            id="prioridade" name="prioridade" required>
                        <option value="1" {{ old('prioridade', 1) == 1 ? 'selected' : '' }}>Baixa</option>
                        <option value="2" {{ old('prioridade') == 2 ? 'selected' : '' }}>Média</option>
                        <option value="3" {{ old('prioridade') == 3 ? 'selected' : '' }}>Alta</option>
                    </select>
                    @error('prioridade')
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
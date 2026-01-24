<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'descricao',
        'completo',
        'data_vencimento',
        'prioridade'
    ];

    protected $casts = [
        'completo' => 'boolean',
        'data_vencimento' => 'date',
    ];

    // Scopes (métodos de consulta)
    public function scopePendentes($query)
    {
        return $query->where('completo', false);
    }

    public function scopeConcluidas($query)
    {
        return $query->where('completo', true);
    }

    public function scopeAtrasadas($query)
    {
        return $query->where('data_vencimento', '<', now())
                     ->where('completo', false);
    }
}
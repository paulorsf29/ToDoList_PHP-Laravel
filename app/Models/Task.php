<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'descricao',
        'completo',
        'due_date',
        'prioridade'
    ];

    protected $cast = [
        'completo' => 'boolean',
        'due_date' => 'date',
    ];
    public function escopoPendente($query){
        return $query->where('completo', false);
    }

    public function escopoAtrasado($query){
        return $query-> where('completo', false);
    }

    public function escopoCompleto($query){
        return $query-> where('completo', true);
    }

    public function scopoAtrasado($query)
    {
        return $query->where('due_date', '<', now())
                     ->where('completed', false);
    }
}

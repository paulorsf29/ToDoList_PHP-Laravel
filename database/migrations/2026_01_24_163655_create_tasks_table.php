<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');              // 'titulo' em vez de 'title'
            $table->text('descricao')->nullable(); // 'descricao' em vez de 'description'
            $table->boolean('completo')->default(false); // 'completo' em vez de 'completed'
            $table->date('data_vencimento')->nullable(); // Sugiro 'data_vencimento' em vez de 'due_date'
            $table->integer('prioridade')->default(1);   // 'prioridade' em vez de 'priority'
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tasks');
    }
};
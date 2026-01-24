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
            $table->string('titulo');              
            $table->text('descricao')->nullable(); 
            $table->boolean('completo')->default(false); 
            $table->date('data_vencimento')->nullable(); 
            $table->integer('prioridade')->default(1);  
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tasks');
    }
};
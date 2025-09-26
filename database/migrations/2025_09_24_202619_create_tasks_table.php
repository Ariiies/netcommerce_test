<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable(); // no se especificaba en la prueba que description pudiera ser nulo, pero tiene sentido que pueda serlo
            $table->boolean('is_completed')->default(false); 
            $table->dateTime('start_at')->nullable(); 
            $table->dateTime('expired_at')->nullable(); 
            $table->timestamps();
            // Las llaves foráneas pueden ser nulas al crear el registro, no se especificaba en la pruena
            // pero tiene sentido que una tarea pueda crearse sin asignar usuario o compañia y que se asigne a posteriori
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->foreignId('company_id')->nullable()->constrained('companies')->cascadeOnDelete();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};

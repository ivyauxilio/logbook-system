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
        Schema::create('log_entries', function (Blueprint $table) {
        $table->id();
        $table->string('file_reference')->nullable();
        $table->string('sender');
        $table->string('receiver');
        $table->string('contact_number')->nullable(); 
        $table->string('description')->nullable();  
        $table->text('action_taken')->nullable();    
        $table->enum('status', ['Pending', 'In Progress', 'Completed'])->default('Pending');
        $table->text('remarks')->nullable();
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_entries');
    }
};
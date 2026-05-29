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
        Schema::create('knowledge_area_graduates', function (Blueprint $table) {
            $table->id();

            $table->foreignId('graduate_id')
                  ->constrained()
                  ->onDelete('cascade');

            $table->foreignId('knowledge_area_id')
                  ->constrained()
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('knowledge_area_graduates');
    }
};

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
        Schema::create('skill_prerequisites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('skill_id')->constrained('skills')->onDelete('cascade');
            $table->foreignId('prerequisite_id')->constrained('skills')->onDelete('cascade');
            $table->timestamps();

            $table->unique(['skill_id', 'prerequisite_id'], 'skill_prerequiste_unique');
            $table->index('skill_id');
            $table->index('prerequisite_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skill_prerequisites');
    }
};

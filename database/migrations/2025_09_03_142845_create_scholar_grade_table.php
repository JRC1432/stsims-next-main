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
        Schema::create('scholar_grade', function (Blueprint $table) {
            $table->id();
            $table->string('term_id', 50)->nullable();
            $table->string('subject_code', 255)->nullable();
            $table->boolean('academic_type')->default(false);
            $table->integer('unit')->nullable();
            $table->string('grade', 255)->nullable();
            $table->string('completion', 255)->nullable();
            $table->string('remarks', 255)->nullable();
            $table->boolean('active_flag')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scholar_grade');
    }
};

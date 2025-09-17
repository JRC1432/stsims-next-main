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
        Schema::create('scholar_term_records', function (Blueprint $table) {
            $table->id();
            $table->string('spas_id', 50);
            $table->string('term_id', 50)->unique();
            $table->string('sy', 50);
            $table->integer('term');
            $table->integer('term_type');
            $table->integer('total_units');
            $table->decimal('gwa', 3, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scholar_term_records');
    }
};

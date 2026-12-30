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
        Schema::create('hackathon_phases', function (Blueprint $table) {
            $table->id();

            $table->foreignId('hackathon_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('phase_key');

            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();

            $table->boolean('is_enabled')->default(true);

            $table->timestamps();

            $table->unique(['hackathon_id', 'phase_key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hackathon_phases');
    }
};

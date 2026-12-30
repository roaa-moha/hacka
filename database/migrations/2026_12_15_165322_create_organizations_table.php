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
    Schema::create('organizations', function (Blueprint $table) {
        $table->id();

        $table->enum('type', [
            'university',
            'company',
            'government',
            'nonprofit',
            'other',
        ]);

        $table->text('description')->nullable();
        $table->string('logo')->nullable();
        $table->string('document')->nullable();
        $table->string('website')->nullable();
        $table->string('address')->nullable();

        $table->enum('status', [
            'pending',
            'approved',
            'rejected',
        ])->default('pending');

        $table->text('rejection_reason')->nullable();

        $table->timestamps();
        $table->softDeletes();
    });
}



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organizations');
    }
};

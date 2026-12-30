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
    Schema::create('hackathons', function (Blueprint $table) {
        $table->id();

        // الجهة المنظمة
        $table->foreignId('organization_id')
            ->constrained()
            ->restrictOnDelete();

        // المعلومات الأساسية
        $table->string('name')->nullable();
        $table->string('logo')->nullable();
        $table->string('type')->nullable();
        $table->string('field')->nullable();

        $table->text('description')->nullable();
        $table->text('objectives')->nullable();

        $table->string('location')->nullable();

        $table->date('start_date')->nullable();
        $table->date('end_date')->nullable();

        $table->integer('target_participants')->nullable();

        $table->text('sponsors_partners')->nullable();

        // الجوائز JSON
        $table->json('prizes')->nullable();

        // شروط المشاركة
        $table->string('target_audience')->nullable();

        $table->integer('min_age')->nullable();
        $table->integer('max_age')->nullable();

        $table->json('target_majors')->nullable();

        $table->integer('min_team_members')->nullable();
        $table->integer('max_team_members')->nullable();

        $table->text('additional_conditions')->nullable();

        // استمارة التسجيل
        $table->boolean('require_project_idea')->default(true);

        // حالة الهاكاثون
        $table->enum('status', ['draft', 'published'])
            ->default('draft');

        $table->timestamp('published_at')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hackathons');
    }
};

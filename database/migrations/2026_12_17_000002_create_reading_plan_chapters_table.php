<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reading_plan_chapters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reading_plan_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('day_number');
            $table->unsignedInteger('position');
            $table->foreignId('book_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('chapter_number');

            $table->index(['reading_plan_id', 'day_number', 'position'], 'reading_plan_chapters_order_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reading_plan_chapters');
    }
};

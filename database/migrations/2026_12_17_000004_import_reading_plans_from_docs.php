<?php

use App\Models\ReadingPlan;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Inserts the plan templates in docs/reading-plans/*.txt (skipping any whose
     * name already exists). To ship more plans later, add a file there and create
     * a new migration that calls the same method.
     */
    public function up(): void
    {
        ReadingPlan::importFromDirectory();
    }

    public function down(): void
    {
        // Intentionally empty: plans may already be in use by readers.
    }
};

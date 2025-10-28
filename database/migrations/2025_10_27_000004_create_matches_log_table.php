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
        Schema::create('matches_log', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->nullable();
            $table->string('user_ip')->nullable();
            $table->decimal('detected_lab_L', 8, 4);
            $table->decimal('detected_lab_a', 8, 4);
            $table->decimal('detected_lab_b', 8, 4);
            $table->foreignId('best_variant_id')->nullable()->constrained('variants')->onDelete('set null');
            $table->decimal('best_deltaE', 8, 4)->nullable();
            $table->json('json_candidates')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matches_log');
    }
};

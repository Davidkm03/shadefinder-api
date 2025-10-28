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
        Schema::create('shades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('variant_id')->constrained('variants')->onDelete('cascade');
            $table->string('shade_name');
            $table->string('hex', 7);
            $table->decimal('lab_L', 8, 4);
            $table->decimal('lab_a', 8, 4);
            $table->decimal('lab_b', 8, 4);
            $table->enum('undertone', ['cool', 'neutral', 'warm', 'olive']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shades');
    }
};

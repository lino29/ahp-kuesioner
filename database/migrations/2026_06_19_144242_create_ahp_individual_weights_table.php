<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ahp_individual_weights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('criterion_id')->constrained()->cascadeOnDelete();
            $table->decimal('weight', 10, 5);
            $table->timestamps();

            $table->unique(['submission_id', 'criterion_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ahp_individual_weights');
    }
};

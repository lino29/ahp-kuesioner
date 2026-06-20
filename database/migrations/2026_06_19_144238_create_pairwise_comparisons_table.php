<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pairwise_comparisons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('asset_category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('left_criterion_id')->constrained('criteria')->cascadeOnDelete();
            $table->foreignId('right_criterion_id')->constrained('criteria')->cascadeOnDelete();
            $table->foreignId('preferred_criterion_id')->nullable()->constrained('criteria')->nullOnDelete();
            $table->integer('intensity');
            $table->decimal('numeric_ratio', 10, 5);
            $table->text('note')->nullable();
            $table->timestamps();

            $table->unique(['submission_id', 'asset_category_id', 'left_criterion_id', 'right_criterion_id'], 'pairwise_unique');
            $table->index(['submission_id', 'asset_category_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pairwise_comparisons');
    }
};

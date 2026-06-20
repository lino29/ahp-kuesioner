<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ahp_consistency_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('asset_category_id')->constrained()->cascadeOnDelete();
            $table->decimal('lambda_max', 10, 5);
            $table->decimal('ci', 10, 5);
            $table->decimal('ri', 10, 5);
            $table->decimal('cr', 10, 5);
            $table->boolean('is_consistent');
            $table->timestamps();

            $table->unique(['submission_id', 'asset_category_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ahp_consistency_results');
    }
};

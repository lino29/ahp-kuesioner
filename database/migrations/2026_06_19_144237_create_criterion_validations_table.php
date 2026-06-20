<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('criterion_validations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('criterion_id')->constrained()->cascadeOnDelete();
            $table->string('relevance_code', 2);
            $table->text('suggestion')->nullable();
            $table->timestamps();

            $table->unique(['submission_id', 'criterion_id']);
            $table->index(['criterion_id', 'relevance_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('criterion_validations');
    }
};

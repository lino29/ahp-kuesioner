<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('general_ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('general_statement_id')->constrained()->cascadeOnDelete();
            $table->integer('rating');
            $table->timestamps();

            $table->unique(['submission_id', 'general_statement_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('general_ratings');
    }
};

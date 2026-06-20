<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ahp_group_weights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ahp_group_run_id')->constrained()->cascadeOnDelete();
            $table->foreignId('criterion_id')->constrained()->cascadeOnDelete();
            $table->decimal('weight', 10, 5);
            $table->integer('rank')->default(0);
            $table->timestamps();

            $table->unique(['ahp_group_run_id', 'criterion_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ahp_group_weights');
    }
};

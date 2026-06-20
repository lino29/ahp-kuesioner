<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('questionnaire_version_id')->constrained()->cascadeOnDelete();
            $table->foreignId('expert_id')->constrained()->cascadeOnDelete();
            $table->foreignId('invitation_id')->constrained()->cascadeOnDelete();
            $table->string('status', 30)->default('Draft');
            $table->string('current_step', 50)->nullable();
            $table->integer('progress_percent')->default(0);
            $table->integer('lock_version')->default(1);
            $table->timestamp('started_at')->useCurrent();
            $table->timestamp('last_saved_at')->useCurrent();
            $table->timestamp('submitted_at')->nullable();
            $table->string('final_checksum')->nullable();
            $table->timestamps();

            $table->index(['questionnaire_version_id', 'status']);
            $table->index(['expert_id', 'questionnaire_version_id']);
            $table->index('last_saved_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};

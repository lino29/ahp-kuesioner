<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submission_consents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('consent_item_id')->constrained()->cascadeOnDelete();
            $table->boolean('accepted')->default(false);
            $table->timestamps();

            $table->unique(['submission_id', 'consent_item_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submission_consents');
    }
};

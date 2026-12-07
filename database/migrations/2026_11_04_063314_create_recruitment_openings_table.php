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
        Schema::create('recruitment_openings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recruitment_period_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description');
            $table->string('division');
            $table->string('location');
            $table->string('poster')->nullable();
            $table->text('benefits')->nullable();
            $table->string('contribution_type');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recruitment_openings');
    }
};

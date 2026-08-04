<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tournament_id')->constrained()->onDelete('cascade');
            $table->foreignId('participant_a_id')->constrained('participants')->onDelete('cascade');
            $table->foreignId('participant_b_id')->constrained('participants')->onDelete('cascade');
            $table->integer('score_a')->nullable();
            $table->integer('score_b')->nullable();
            $table->foreignId('winner_id')->nullable()->constrained('participants')->onDelete('set null');
            $table->integer('point_awarded')->nullable();
            $table->enum('status', ['scheduled', 'ongoing', 'finished'])->default('scheduled');
            $table->foreignId('referee_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('played_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};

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

            $table->foreignId('pool_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('team1_id')
                ->constrained('teams')
                ->cascadeOnDelete();

            $table->foreignId('team2_id')
                ->constrained('teams')
                ->cascadeOnDelete();

            $table->foreignId('field_id')
                ->nullable()
                ->constrained('fields')
                ->nullOnDelete();

            $table->foreignId('referee_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->dateTime('match_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};
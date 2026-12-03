<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('option_trajet', function (Blueprint $table) {
            $table->id();

            $table->foreignId('trajet_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('option_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->unique(['trajet_id', 'option_id']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('option_trajet');
    }
};
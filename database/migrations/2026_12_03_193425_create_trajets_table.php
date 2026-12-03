<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trajets', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('ville_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->string('destination');

            $table->dateTime('date_depart');

            $table->unsignedInteger('places_disponibles');

            $table->decimal('prix', 8, 2);

            $table->text('description')->nullable();

            $table->boolean('climatisation')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trajets');
    }
};
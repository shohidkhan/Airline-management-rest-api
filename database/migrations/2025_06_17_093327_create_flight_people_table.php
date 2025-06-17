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
        Schema::create('flight_people', function (Blueprint $table) {
            $table->id();
              $table->id();
            $table->unsignedBigInteger('flight_id');
            $table->foreign('flight_id')->references('id')->on('flights')->cascadeOnDelete()->cascadeOnUpdate();

            $table->unsignedBigInteger('people_id');
            $table->foreign('people_id')->references('id')->on('people')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flight_people');
    }
};

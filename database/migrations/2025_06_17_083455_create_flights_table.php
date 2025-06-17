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
        Schema::create('flights', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('signature_id');
            $table->foreign('signature_id')->references('id')->on('signatures')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('flight_no')->nullable();
            $table->string('flight_date')->nullable();
            $table->string('departure')->nullable();
            $table->string('arrival')->nullable();
            $table->string('registration_number')->nullable();
            $table->string('eapis')->nullable();
            $table->string('owner')->nullable();
            $table->string('icao')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flights');
    }
};

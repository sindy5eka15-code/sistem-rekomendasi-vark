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
        Schema::create('hasil_kuesioners', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('v');
            $table->unsignedTinyInteger('a');
            $table->unsignedTinyInteger('r');
            $table->unsignedTinyInteger('k');
            $table->string('hasil');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_kuesioners');
    }
};
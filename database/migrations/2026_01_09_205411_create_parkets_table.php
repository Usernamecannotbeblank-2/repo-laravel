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
        Schema::create('parkets', function (Blueprint $table) {
            $table->id();
            $table->string('vrsta_drveta');
            $table->enum('klasa_parketa', ['A', 'B', 'C']);
            $table->string('boja');
            $table->string('vrsta');
            $table->decimal('cena_po_m2', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parkets');
    }
};

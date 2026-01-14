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
        Schema::disableForeignKeyConstraints();

        Schema::create('evidencijas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('radnik_id')->constrained('users');
            $table->foreignId('zaliha_id')->constrained();
            $table->dateTime('vreme_azuriranja');
            $table->timestamps();
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evidencijas');
    }
};

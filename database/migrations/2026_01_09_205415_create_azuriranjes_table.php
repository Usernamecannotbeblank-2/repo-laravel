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

        Schema::create('azuriranjes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parket_id')->constrained();
            $table->foreignId('vlasnik_id')->constrained('users');
            $table->string('polje');
            $table->string('stara_vrednost')->nullable();
            $table->string('nova_vrednost')->nullable();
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
        Schema::dropIfExists('azuriranjes');
    }
};

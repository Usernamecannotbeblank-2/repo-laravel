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

        Schema::create('porudzbinas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('zaliha_id')->constrained();
            $table->foreignId('kupac_id')->constrained('users');
            $table->foreignId('vozac_id')->nullable()->constrained('users');
            $table->enum('status', ['kreirana', 'u_transportu', 'isporucena', 'neuspesna'])->default('kreirana');
            $table->string('adresa_isporuke');
            $table->decimal('porucena_kolicina', 10, 2);
            $table->timestamps();
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('porudzbinas');
    }
};

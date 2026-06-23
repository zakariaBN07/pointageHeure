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
    Schema::create('pointages', function (Blueprint $table) {
        $table->id();
        $table->string('ingenieur_name'); // Hada huwa li kan na9s w dayr mochkil
        $table->string('type_ingenieur');
        $table->string('specialite_be')->nullable();
        $table->integer('affaire_id');
        $table->double('heures', 8, 2);
        $table->timestamps();
        $table->date('date_pointage'); // <--- Zid had l-ligne jdid
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pointages');
    }
};

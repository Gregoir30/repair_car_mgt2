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
        Schema::create('vehicules', function (Blueprint $table) {
        $table->id();
        $table->string('immatriculation')->unique();
        $table->string('marque');
        $table->string('modele');
        $table->smallInteger('annee')->nullable();
        $table->string('numero_chassis')->nullable();
        $table->integer('puissance_fiscale')->nullable();
        $table->string('type_vehicule')->nullable();
        $table->foreignId('client_id')->constrained('clients');
        $table->string('couleur')->nullable();
        $table->integer('kilometrage')->nullable();
        $table->string('carrosserie')->nullable();
        $table->string('energie')->nullable();
        $table->string('boite')->nullable();
        $table->date('date_mise_en_circulation')->nullable();
        $table->date('date_dernier_ct')->nullable();
        $table->text('observations')->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicules');
    }
};
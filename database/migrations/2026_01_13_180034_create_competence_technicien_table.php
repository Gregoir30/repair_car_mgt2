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
        Schema::create('competence_technicien', function (Blueprint $table) {
            $table->id();
            $table->foreignId('technicien_id')->constrained('techniciens')->onDelete('cascade');
            $table->foreignId('competence_id')->constrained('competences')->onDelete('cascade');
            $table->integer('niveau')->nullable()->comment('Niveau de 1 à 5');
            $table->integer('annees_experience')->nullable()->comment('Années d\'expérience spécifique');
            $table->text('commentaire')->nullable()->comment('Commentaire sur cette compétence');
            $table->timestamps();
            
            // Une compétence ne peut être associée qu'une fois à un technicien
            $table->unique(['technicien_id', 'competence_id']);
            
            // Index pour les recherches
            $table->index('technicien_id');
            $table->index('competence_id');
            $table->index('niveau');
            $table->index(['technicien_id', 'niveau']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('competence_technicien');
    }
};

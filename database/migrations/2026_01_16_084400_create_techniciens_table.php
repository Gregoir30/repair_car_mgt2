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
        Schema::create('techniciens', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 100);
            $table->string('prenom', 100);
            $table->string('email')->nullable()->unique();
            $table->string('telephone');
            $table->string('specialite', 50);
            $table->integer('experience')->nullable()->default(0);
            $table->boolean('actif')->default(true);
            $table->boolean('disponible')->default(true);
            $table->json('competences')->nullable();
            $table->decimal('note', 3, 1)->nullable()->comment('Note sur 5');
            $table->text('commentaires')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            // Index pour optimiser les recherches
            $table->index('nom');
            $table->index('prenom');
            $table->index('specialite');
            $table->index('actif');
            $table->index('disponible');
            $table->index(['actif', 'disponible']);
            $table->index('created_at');
        });
        
        // Si vous voulez une table pivot pour les compétences (plus flexible)
        // Schema::create('competence_technicien', function (Blueprint $table) {
        //     $table->id();
        //     $table->foreignId('technicien_id')->constrained()->onDelete('cascade');
        //     $table->string('competence', 100);
        //     $table->integer('niveau')->nullable()->comment('Niveau de 1 à 5');
        //     $table->timestamps();
            
        //     $table->unique(['technicien_id', 'competence']);
        //     $table->index('competence');
        // });
        
        // Table des compétences prédéfinies
        // Schema::create('competences', function (Blueprint $table) {
        //     $table->id();
        //     $table->string('code', 50)->unique();
        //     $table->string('nom', 100);
        //     $table->string('categorie', 50)->nullable();
        //     $table->text('description')->nullable();
        //     $table->boolean('active')->default(true);
        //     $table->timestamps();
            
        //     $table->index('categorie');
        //     $table->index('active');
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('competence_technicien');
        Schema::dropIfExists('competences');
        Schema::dropIfExists('techniciens');
    }
};
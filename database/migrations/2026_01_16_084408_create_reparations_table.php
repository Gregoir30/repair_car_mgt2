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
        Schema::create('reparations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('vehicule_id')
                ->constrained('vehicules')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignId('technicien_id')
                ->nullable()
                ->constrained('techniciens')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->foreignId('piece_id')
                ->nullable() // ⚠️ OBLIGATOIRE avec SET NULL
                ->constrained('pieces')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->date('date');

            $table->integer('duree_main_oeuvre')->nullable();


            // 👉 on place cout_total JUSTE APRÈS, sans after()
            $table->decimal('cout_total', 10, 2)->nullable();
            $table->decimal(    'cout_main_oeuvre', 10, 2)->nullable();
            $table->text('objet_reparation');

            $table->enum('statut', [
                'en_attente',
                'en_cours',
                'termine',
                'annule'
            ])->default('en_attente');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reparations');
    }
};

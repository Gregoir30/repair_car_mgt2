<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pieces', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('reference')->nullable()->unique();
            $table->text('description')->nullable();
            $table->integer('quantite')->default(0);
            $table->decimal('prix', 10, 2)->default(0.00);
            $table->string('categorie')->default('autre');
            $table->string('fournisseur')->nullable();
            $table->integer('stock_min')->default(5);
            $table->string('localisation')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->softDeletes();
            $table->timestamps();
            
            // Index
            $table->index('nom');
            $table->index('categorie');
            $table->index('fournisseur');
            $table->index(['quantite', 'stock_min']); // Pour les requêtes de stock faible
        });
    }

    public function down()
    {
        Schema::dropIfExists('pieces');
    }
};
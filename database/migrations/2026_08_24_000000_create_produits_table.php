<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécute la migration : crée la table "produits".
     */
    public function up(): void
    {
        Schema::create('produits', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('prix', 10, 2);
            $table->integer('stock')->default(0);
            $table->boolean('est_visible')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Annule la migration : supprime la table "produits".
     */
    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};

<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCommandesTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Créer la table commandes
        Schema::create('commandes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('nom');
            $table->string('prenom');
            $table->string('ville');
            $table->string('adresse');
            $table->string('email');
            $table->unsignedBigInteger('telephone');
            $table->string('notes');
            $table->string('methode_de_livraison');
            $table->float('total');
            $table->boolean('status')->default(0);
            $table->timestamps();

            // Définir la clé étrangère avec cascade sur suppression
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        // Créer la table details_commandes
        Schema::create('details_commandes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('commande_id');
            $table->unsignedBigInteger('produit_id');
            $table->integer('quantite');
            $table->timestamps();

            $table->foreign('commande_id')->references('id')->on('commandes')->onDelete('cascade');
            $table->foreign('produit_id')->references('id_produit')->on('produits')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('details_commandes');
        Schema::dropIfExists('commandes');
    }
}

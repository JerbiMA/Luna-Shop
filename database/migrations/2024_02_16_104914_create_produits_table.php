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
        Schema::create('categories', function (Blueprint $table) {
            $table->bigIncrements('categorie_id');
            $table->timestamps();
            $table->integer('level')->default(0);
            $table->string('banner')->nullable();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->foreign('parent_id')->references('categorie_id')->on('categories')->onDelete('cascade');
        });

        Schema::create('produits', function (Blueprint $table) {
            $table->bigIncrements('id_produit');
            $table->timestamps();
            $table->string('nom_produit');
            $table->string('description_produit');
            $table->integer('qt_stock');
            $table->integer('stock_avertissement');
            $table->boolean('payement_en_livrison');
            $table->date('debut_remise')->nullable();
            $table->date('fin_remise')->nullable();
            $table->string('marque');
            $table->double('prix');
            $table->unsignedBigInteger('id_categorie')->nullable();
            $table->foreign('id_categorie')->references('categorie_id')->on('categories');
        });

        Schema::create('attributs', function (Blueprint $table) {
            $table->bigIncrements('attribut_id');
            $table->timestamps();
            $table->string('nom');
            $table->string('type');
            $table->string('description');
            $table->json('unite')->nullable();
   
        });
        
        Schema::create('variations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('produit_id');
            $table->unsignedBigInteger('attribut_id');
            $table->string('valeur');
            $table->integer('parent_id');
            $table->string('unite')->nullable();
            $table->boolean('attribut_variatif');
            $table->timestamps();
        
            // Define foreign key constraints
            $table->foreign('produit_id')->references('id_produit')->on('produits')->onDelete('cascade');
            $table->foreign('attribut_id')->references('attribut_id')->on('attributs')->onDelete('cascade');    
        });    
      
        Schema::create('unites', function (Blueprint $table) {
            $table->bigIncrements('unite_id');
            $table->timestamps();
            $table->string('nom');


        });

        Schema::create('valeur_attributs', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('valeur');
            $table->unsignedBigInteger('attribut_id');
            $table->foreign('attribut_id')->references('attribut_id')->on('attributs')->onDelete('cascade');            
            
        });

        Schema::create('categories_attributs', function (Blueprint $table) {
            $table->unsignedBigInteger('categorie_id');
            $table->unsignedBigInteger('attribut_id');
            $table->timestamps();

            // Define foreign key constraints
            $table->foreign('categorie_id')->references('categorie_id')->on('categories')->onDelete('cascade');
            $table->foreign('attribut_id')->references('attribut_id')->on('attributs')->onDelete('cascade');
            
            // Define a composite primary key
            $table->primary(['categorie_id', 'attribut_id']);
        });
        
        
        Schema::create('uploads', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('produit_id')->nullable();
            $table->unsignedBigInteger('categorie_id')->nullable();
            $table->boolean('marque');
            $table->string('path');
            $table->string('type');
            $table->timestamps();
            $table->foreign('produit_id')->references('id_produit')->on('produits')->onDelete('cascade');
            $table->foreign('categorie_id')->references('categorie_id')->on('categories')->onDelete('cascade');
        });
           
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};

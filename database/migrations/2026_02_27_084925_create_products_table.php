<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('nom_produit');
            $table->string('slug')->unique();
            $table->decimal('prix', 8, 2);
            $table->decimal('ancien_prix', 8, 2)->nullable();
            $table->text('detail')->nullable();
            $table->string('categorie');
            $table->string('producteur')->nullable();
            $table->integer('stock')->default(0);
            $table->string('image');
            $table->integer('reaction_count')->default(0); // commence à 0
            $table->float('rating')->default(0); // moyenne étoiles
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
}

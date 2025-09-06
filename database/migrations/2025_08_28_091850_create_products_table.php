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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string("product_name" , 55) ;
            $table->string("product_description" , 255) ;
            $table->integer("product_price") ;
            $table->integer("product_sale") ;
            $table->integer("stock_quantity") ;
            $table->string("category" , 50) ;
            $table->string("brand" , 55) ;
            $table->string("weight" , 50) ;
            $table->string("product_image" , 255) ;
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

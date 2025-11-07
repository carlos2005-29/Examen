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
        Schema::create('carts', function (Blueprint $table) {
            $table->id('idcart');
            $table->integer('quantity');
            $table->unsignedBigInteger('users_iduser');
            $table->unsignedBigInteger('products_idproduct')->nullable();
            $table->unsignedBigInteger('services_idservice')->nullable();
            $table->foreign('users_iduser')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('products_idproduct')->references('idproduct')->on('products')->onDelete('cascade');
            $table->foreign('services_idservice')->references('idservice')->on('services')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};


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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id('idvehicle');
            $table->string('brand', 45);
            $table->string('model', 45);
            $table->string('year', 45);
            $table->string('plate', 45);
            $table->string('type', 45);
            $table->foreignId('deliveries_iddelivery')->constrained('deliveries', 'iddelivery')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};


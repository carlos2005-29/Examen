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
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id('iddelivery');
            $table->string('gender', 45);
            $table->string('birth_date', 45);
            $table->string('vehicle_type', 45);
            $table->string('dni_document_front', 45);
            $table->string('dni_document_back', 45);
            $table->string('driving_license', 45);
            $table->string('transit_license', 45);
            $table->string('mandatory_insurance', 45);
            $table->string('profile_photo', 45);
            $table->unsignedBigInteger('users_iduser');
            $table->foreign('users_iduser')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};


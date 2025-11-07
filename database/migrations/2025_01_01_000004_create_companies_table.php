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
        Schema::create('companies', function (Blueprint $table) {
            $table->id('idcompany');
            $table->string('company_name', 45);
            $table->string('legal_representative_name', 45);
            $table->string('legal_representative_lastname', 45);
            $table->string('legal_representative_dni', 45);
            $table->string('nit', 45);
            $table->string('person_type', 45);
            $table->string('legal_representative_email', 45);
            $table->string('legal_name_company', 45);
            $table->string('pdf_single_tax_registry', 45);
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
        Schema::dropIfExists('companies');
    }
};


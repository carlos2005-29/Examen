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
        Schema::create('roles_users', function (Blueprint $table) {
            $table->unsignedBigInteger('users_iduser');
            $table->unsignedBigInteger('roles_idrole');
            $table->foreign('users_iduser')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('roles_idrole')->references('idrole')->on('roles')->onDelete('cascade');
            $table->primary(['users_iduser', 'roles_idrole']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roles_users');
    }
};


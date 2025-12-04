<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('users', function (Blueprint $table) {
        $table->id('user_id');
        $table->unsignedBigInteger('role_id');
        $table->string('firstname');
        $table->string('middlename')->nullable();
        $table->string('lastname');
        $table->string('email')->unique();
        $table->string('password');
        $table->string('phone_number')->nullable();
        $table->string('user_status')->default('active');
        $table->string('user_address')->nullable();
        $table->timestamps();

        $table->foreign('role_id')->references('role_id')->on('roles');
    });
}

public function down()
{
    Schema::dropIfExists('users');
}

};

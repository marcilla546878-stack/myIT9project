<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('products', function (Blueprint $table) {
        $table->id('product_id');
        $table->unsignedBigInteger('category_id');
        $table->string('product_name');
        $table->decimal('product_price', 10, 2);
        $table->text('product_desc')->nullable();
        $table->string('product_image')->nullable();
        $table->string('status')->default('active');
        $table->integer('quantity')->default(0);
        $table->timestamps();

        $table->foreign('category_id')->references('category_id')->on('categories');
    });
}

public function down()
{
    Schema::dropIfExists('products');
}

};

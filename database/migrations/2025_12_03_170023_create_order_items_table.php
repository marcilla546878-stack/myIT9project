<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('order_items', function (Blueprint $table) {
        $table->id('item_id');
        $table->unsignedBigInteger('order_id');
        $table->unsignedBigInteger('product_id');
        $table->integer('quantity');
        $table->decimal('price', 10, 2);
        $table->string('status')->default('active');
        $table->timestamps();

        $table->foreign('order_id')->references('order_id')->on('orders');
        $table->foreign('product_id')->references('product_id')->on('products');
    });
}

public function down()
{
    Schema::dropIfExists('order_items');
}

};

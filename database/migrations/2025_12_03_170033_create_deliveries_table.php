<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('deliveries', function (Blueprint $table) {
        $table->id('delivery_id');
        $table->unsignedBigInteger('order_id');
        $table->unsignedBigInteger('payment_id');
        $table->date('delivery_date')->nullable();
        $table->string('delivery_status')->default('pending');
        $table->timestamp('delivered_at')->nullable();
        $table->timestamps();

        $table->foreign('order_id')->references('order_id')->on('orders');
        $table->foreign('payment_id')->references('payment_id')->on('payments');
    });
}

public function down()
{
    Schema::dropIfExists('deliveries');
}

};

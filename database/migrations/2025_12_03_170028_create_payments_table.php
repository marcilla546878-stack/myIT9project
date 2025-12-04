<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('payments', function (Blueprint $table) {
        $table->id('payment_id');
        $table->unsignedBigInteger('order_id');
        $table->string('payment_method');
        $table->string('payment_status')->default('pending');
        $table->decimal('total_paid', 10, 2);
        $table->string('reference_number')->nullable();
        $table->string('proof_of_payment')->nullable();
        $table->timestamps();

        $table->foreign('order_id')->references('order_id')->on('orders');
    });
}

public function down()
{
    Schema::dropIfExists('payments');
}

};

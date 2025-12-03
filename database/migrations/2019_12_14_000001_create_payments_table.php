<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentsTable extends Migration
{
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id('payment_ID');
            $table->unsignedBigInteger('order_ID');
            $table->string('payment_method', 100)->nullable();
            $table->timestamp('payment_date')->useCurrent();
            $table->string('proof_of_payment')->nullable(); // store file path
            $table->string('payment_status', 50)->default('pending');
            $table->timestamps();

            $table->foreign('order_ID')->references('order_ID')->on('orders')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('payments');
    }
}

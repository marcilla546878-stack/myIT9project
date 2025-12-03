<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id('order_ID');
            $table->unsignedBigInteger('user_ID');
            $table->decimal('total', 10, 2);
            $table->timestamp('date')->useCurrent();
            $table->string('status', 50)->default('pending');
            $table->timestamps();

            $table->foreign('user_ID')->references('user_ID')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('orders');
    }
}

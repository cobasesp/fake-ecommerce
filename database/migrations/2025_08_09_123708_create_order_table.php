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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->integer('status');
            $table->integer('total');
            $table->string('user_id');
            $table->string('user_name');
            $table->string('user_lastname');
            $table->string('address');
            $table->string('zipcode');
            $table->string('city');
            $table->string('state');
            $table->string('shipping_method');
            $table->string('payment_token');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

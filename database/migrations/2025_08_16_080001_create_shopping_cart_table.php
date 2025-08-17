<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateShoppingCartTable extends Migration
{
    public function up()
    {
        Schema::create('shopping_cart', function (Blueprint $table) {
            $table->id();
            $table->string('session_id');
            $table->string('user_type')->nullable(); // student, freelancer, client, mentor
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('item_type'); // course, service
            $table->unsignedBigInteger('item_id');
            $table->integer('quantity')->default(1);
            $table->decimal('price', 10, 2);
            $table->json('options')->nullable(); // Additional options like course duration, service extras
            $table->timestamps();
            
            $table->index(['session_id']);
            $table->index(['user_type', 'user_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('shopping_cart');
    }
}

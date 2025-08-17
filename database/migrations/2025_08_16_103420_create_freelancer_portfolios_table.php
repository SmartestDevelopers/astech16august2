<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFreelancerPortfoliosTable extends Migration
{
    public function up()
    {
        Schema::create('freelancer_portfolios', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('freelancer_id');
            $table->string('title');
            $table->text('description');
            $table->string('image');
            $table->string('client_name')->nullable();
            $table->string('project_url')->nullable();
            $table->json('technologies_used')->nullable();
            $table->decimal('project_budget', 10, 2)->nullable();
            $table->integer('completion_days')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->timestamps();

            $table->foreign('freelancer_id')->references('id')->on('freelancer_applications')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('freelancer_portfolios');
    }
}

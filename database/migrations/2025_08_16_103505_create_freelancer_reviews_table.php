<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFreelancerReviewsTable extends Migration
{
    public function up()
    {
        Schema::create('freelancer_reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('freelancer_id');
            $table->unsignedBigInteger('client_id')->nullable();
            $table->string('client_name');
            $table->string('client_email')->nullable();
            $table->integer('rating'); // 1-5 stars
            $table->text('review');
            $table->string('project_type')->nullable();
            $table->decimal('project_budget', 10, 2)->nullable();
            $table->boolean('is_verified')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->timestamps();

            $table->foreign('freelancer_id')->references('id')->on('freelancer_applications')->onDelete('cascade');
            $table->foreign('client_id')->references('id')->on('client_applications')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('freelancer_reviews');
    }
}

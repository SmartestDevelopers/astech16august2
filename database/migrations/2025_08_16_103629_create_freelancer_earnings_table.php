<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFreelancerEarningsTable extends Migration
{
    public function up()
    {
        Schema::create('freelancer_earnings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('freelancer_id');
            $table->unsignedBigInteger('project_id')->nullable();
            $table->string('transaction_id')->unique();
            $table->string('type'); // milestone, bonus, tip, etc.
            $table->decimal('amount', 10, 2);
            $table->decimal('platform_fee', 8, 2)->default(0);
            $table->decimal('net_amount', 10, 2);
            $table->string('currency', 3)->default('USD');
            $table->enum('status', ['pending', 'completed', 'withdrawn', 'on_hold'])->default('pending');
            $table->text('description')->nullable();
            $table->timestamp('earned_at');
            $table->timestamp('withdrawn_at')->nullable();
            $table->timestamps();

            $table->foreign('freelancer_id')->references('id')->on('freelancer_applications')->onDelete('cascade');
            $table->foreign('project_id')->references('id')->on('projects')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('freelancer_earnings');
    }
}

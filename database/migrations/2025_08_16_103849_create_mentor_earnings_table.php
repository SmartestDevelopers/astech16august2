<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMentorEarningsTable extends Migration
{
    public function up()
    {
        Schema::create('mentor_earnings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('mentor_id');
            $table->unsignedBigInteger('course_id')->nullable();
            $table->unsignedBigInteger('student_id')->nullable();
            $table->string('transaction_id')->unique();
            $table->string('type'); // course_sale, consultation, etc.
            $table->decimal('amount', 10, 2);
            $table->decimal('platform_fee', 8, 2)->default(0);
            $table->decimal('net_amount', 10, 2);
            $table->string('currency', 3)->default('USD');
            $table->enum('status', ['pending', 'completed', 'withdrawn', 'on_hold'])->default('pending');
            $table->text('description')->nullable();
            $table->timestamp('earned_at');
            $table->timestamp('withdrawn_at')->nullable();
            $table->timestamps();

            $table->foreign('mentor_id')->references('id')->on('mentors')->onDelete('cascade');
            $table->foreign('course_id')->references('id')->on('courses')->onDelete('set null');
            $table->foreign('student_id')->references('id')->on('students')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('mentor_earnings');
    }
}

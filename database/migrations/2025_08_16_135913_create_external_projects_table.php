<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExternalProjectsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('external_projects', function (Blueprint $table) {
            $table->id();
            $table->string('external_id')->unique(); // Unique ID from external platform
            $table->string('platform'); // upwork, freelancer, fiverr, etc.
            $table->string('title');
            $table->text('description');
            $table->string('category')->nullable();
            $table->json('skills')->nullable(); // Required skills as JSON array
            $table->decimal('budget_min', 10, 2)->nullable();
            $table->decimal('budget_max', 10, 2)->nullable();
            $table->string('budget_type')->default('fixed'); // fixed, hourly
            $table->string('country'); // USA, UK, Canada, Australia
            $table->string('client_location')->nullable();
            $table->enum('experience_level', ['entry', 'intermediate', 'expert'])->default('intermediate');
            $table->string('duration')->nullable();
            $table->string('external_url'); // URL to original project
            $table->enum('status', ['open', 'closed', 'assigned', 'expired'])->default('open');
            $table->timestamp('posted_at')->nullable();
            $table->timestamp('deadline')->nullable();
            $table->integer('proposals_count')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_checked_at')->nullable();
            $table->timestamps();
            
            // Indexes for better performance
            $table->index(['platform', 'country']);
            $table->index(['status', 'is_active']);
            $table->index(['posted_at', 'country']);
            $table->index('category');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('external_projects');
    }
}

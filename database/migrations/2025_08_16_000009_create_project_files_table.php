<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectFilesTable extends Migration
{
    public function up()
    {
        Schema::create('project_files', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('project_id');
            $table->unsignedBigInteger('milestone_id')->nullable();
            $table->string('original_name');
            $table->string('stored_name');
            $table->string('file_path');
            $table->string('file_type');
            $table->bigInteger('file_size'); // in bytes
            $table->enum('uploaded_by_type', ['client', 'freelancer', 'admin']);
            $table->unsignedBigInteger('uploaded_by_id');
            $table->text('description')->nullable();
            $table->enum('category', ['requirement', 'deliverable', 'reference', 'other'])->default('other');
            $table->boolean('is_public')->default(false); // visible to both client and freelancer
            $table->timestamps();
            
            // Foreign key constraints
            $table->foreign('project_id')->references('id')->on('projects')->onDelete('cascade');
            $table->foreign('milestone_id')->references('id')->on('project_milestones')->onDelete('cascade');
            
            // Indexes
            $table->index(['project_id']);
            $table->index(['milestone_id']);
            $table->index(['uploaded_by_type', 'uploaded_by_id']);
            $table->index(['category']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('project_files');
    }
}

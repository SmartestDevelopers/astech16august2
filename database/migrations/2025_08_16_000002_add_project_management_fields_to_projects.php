<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProjectManagementFieldsToProjects extends Migration
{
    public function up()
    {
        Schema::table('projects', function (Blueprint $table) {
            // Add priority field
            $table->enum('priority', ['low', 'medium', 'high', 'urgent'])->default('medium')->after('status');
            
            // Add payment tracking fields
            $table->decimal('total_amount', 10, 2)->default(0)->after('completed_at');
            $table->decimal('paid_amount', 10, 2)->default(0)->after('total_amount');
            $table->decimal('remaining_amount', 10, 2)->default(0)->after('paid_amount');
        });
    }

    public function down()
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['priority', 'total_amount', 'paid_amount', 'remaining_amount']);
        });
    }
}

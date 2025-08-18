<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAuthFieldsToClientsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->string('password')->nullable()->after('contact_email');
            
            // Form compatibility fields
            $table->string('name')->nullable()->after('password');
            $table->string('email')->nullable()->after('name');
            $table->string('phone')->nullable()->after('email');
            $table->text('project_description')->nullable()->after('phone');
            $table->string('budget_range')->nullable()->after('project_description');
            $table->string('timeline')->nullable()->after('budget_range');
            $table->json('required_skills')->nullable()->after('timeline');
            $table->string('region')->nullable()->after('required_skills');
            $table->string('website')->nullable()->after('region');
            $table->string('linkedin')->nullable()->after('website');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn([
                'password', 'name', 'email', 'phone', 'project_description',
                'budget_range', 'timeline', 'required_skills', 'region', 'website', 'linkedin'
            ]);
        });
    }
}

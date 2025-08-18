<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAuthFieldsToFreelancersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('freelancers', function (Blueprint $table) {
            $table->string('password')->nullable()->after('email');
            
            // Form compatibility fields
            $table->string('profession')->nullable()->after('password');
            $table->string('region')->nullable()->after('profession');
            $table->text('about')->nullable()->after('region');
            $table->string('portfolio_link')->nullable()->after('about');
            $table->string('linkedin')->nullable()->after('portfolio_link');
            $table->string('fiverr')->nullable()->after('linkedin');
            $table->string('facebook')->nullable()->after('fiverr');
            $table->string('upwork')->nullable()->after('facebook');
            $table->string('picture')->nullable()->after('upwork');
            $table->boolean('apply_for_interview')->default(false)->after('picture');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('freelancers', function (Blueprint $table) {
            $table->dropColumn([
                'password', 'profession', 'region', 'about', 'portfolio_link',
                'linkedin', 'fiverr', 'facebook', 'upwork', 'picture', 'apply_for_interview'
            ]);
        });
    }
}

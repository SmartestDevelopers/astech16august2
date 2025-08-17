<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFormFieldsToFreelancersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('freelancers', function (Blueprint $table) {
            $table->string('experience_level')->nullable()->after('experience_years');
            $table->string('availability')->nullable()->after('availability_status');
            $table->string('portfolio_url')->nullable()->after('portfolio_links');
            $table->boolean('is_available')->default(true)->after('is_active');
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
            $table->dropColumn(['experience_level', 'availability', 'portfolio_url', 'is_available']);
        });
    }
}

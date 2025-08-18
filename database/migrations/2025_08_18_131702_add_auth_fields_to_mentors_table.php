<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAuthFieldsToMentorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('mentors', function (Blueprint $table) {
            $table->string('password')->nullable()->after('email');
            
            // Form compatibility fields
            $table->string('profession')->nullable()->after('password');
            $table->string('education')->nullable()->after('profession');
            $table->string('certifications')->nullable()->after('education');
            $table->string('availability')->nullable()->after('certifications');
            $table->string('mentorship_type')->nullable()->after('availability');
            $table->string('linkedin')->nullable()->after('mentorship_type');
            $table->string('portfolio_link')->nullable()->after('linkedin');
            $table->string('picture')->nullable()->after('portfolio_link');
            $table->boolean('willing_to_volunteer')->default(false)->after('picture');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('mentors', function (Blueprint $table) {
            $table->dropColumn([
                'password', 'profession', 'education', 'certifications', 'availability',
                'mentorship_type', 'linkedin', 'portfolio_link', 'picture', 'willing_to_volunteer'
            ]);
        });
    }
}

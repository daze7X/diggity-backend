<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('careers', function (Blueprint $table) {
            $table->string('level')->nullable()->after('location'); // Junior, Middle, Senior, dll
            $table->decimal('salary_min', 15, 2)->nullable()->after('level');
            $table->decimal('salary_max', 15, 2)->nullable()->after('salary_min');
            $table->string('education')->nullable()->after('salary_max');
            $table->timestamp('closing_date')->nullable()->after('education');
            $table->json('responsibilities')->nullable()->after('description');
            $table->json('nice_to_have')->nullable()->after('requirements');
            $table->json('benefits')->nullable()->after('nice_to_have');
            $table->json('required_skills')->nullable()->after('benefits');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('careers', function (Blueprint $table) {
            $table->dropColumn([
                'level',
                'salary_min',
                'salary_max',
                'education',
                'closing_date',
                'responsibilities',
                'nice_to_have',
                'benefits',
                'required_skills'
            ]);
        });
    }
};

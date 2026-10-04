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
        Schema::table('blogs', function (Blueprint $table) {
            $table->string('content_type')->default('blog')->after('slug'); // blog, news, success_story, dll
            $table->text('excerpt')->nullable()->after('content_type');
            $table->string('author')->nullable()->after('content');
            $table->timestamp('published_date')->nullable()->after('author');
            $table->string('status')->default('draft')->after('published_date'); // draft, published, archived
            $table->boolean('is_featured')->default(false)->after('status');
            $table->integer('featured_priority')->nullable()->after('is_featured');
            $table->json('tags')->nullable()->after('featured_priority');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->dropColumn([
                'content_type',
                'excerpt',
                'author',
                'published_date',
                'status',
                'is_featured',
                'featured_priority',
                'tags'
            ]);
        });
    }
};

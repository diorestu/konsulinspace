<?php

use App\Models\Article;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach (DatabaseSeeder::defaultArticlesData() as $articleData) {
            Article::firstOrCreate(
                ['slug' => $articleData['slug']],
                $articleData
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $slugs = array_column(DatabaseSeeder::defaultArticlesData(), 'slug');
        Article::whereIn('slug', $slugs)->delete();
    }
};

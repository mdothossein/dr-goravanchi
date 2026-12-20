<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // service pages, about, FAQ, home… (WordPress "pages")
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('locale', 5);
            // stored decoded, exactly as in the WordPress URL (may be Persian)
            $table->string('slug', 191);
            $table->string('template', 40)->default('page');
            $table->string('title');
            $table->string('h1')->nullable();
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 320)->nullable();
            $table->text('excerpt')->nullable();
            $table->longText('body')->nullable();
            $table->json('data')->nullable();
            $table->string('image_url')->nullable();
            $table->string('status', 20)->default('draft');
            // pages in different languages with the same group are translations of each other
            $table->string('translation_group', 64)->nullable()->index();
            $table->unsignedBigInteger('wp_id')->nullable()->index();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->unique(['locale', 'slug']);
            $table->index(['locale', 'status']);
        });

        // blog articles (WordPress "drg_article"), under /blog/{slug}/ and /en/blog/{slug}/
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('locale', 5);
            $table->string('slug', 191);
            $table->string('title');
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 320)->nullable();
            $table->text('excerpt')->nullable();
            $table->longText('body')->nullable();
            $table->string('image_url')->nullable();
            // service page this article links back to
            $table->foreignId('page_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status', 20)->default('draft');
            $table->string('translation_group', 64)->nullable()->index();
            $table->unsignedBigInteger('wp_id')->nullable()->index();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->unique(['locale', 'slug']);
            $table->index(['locale', 'status', 'published_at']);
        });

        // 301 redirects and 410 gone, looked up only when a request 404s
        Schema::create('redirects', function (Blueprint $table) {
            $table->id();
            $table->string('from_path', 500)->unique();
            $table->string('to_path', 500)->nullable();
            $table->unsignedSmallInteger('status')->default(301);
            $table->unsignedInteger('hits')->default(0);
            $table->string('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('redirects');
        Schema::dropIfExists('articles');
        Schema::dropIfExists('pages');
    }
};

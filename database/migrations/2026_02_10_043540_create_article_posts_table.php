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
        Schema::create('article_posts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_category');
            $table->string('title');
            $table->string('seo_title')->nullable();
            $table->text('short_desc')->nullable();
            $table->string('slug');
            $table->longText('content');
            $table->integer('view_count')->default(0);
            $table->string('banner_image')->nullable();
            $table->enum('status', ['Active', 'Not-Active'])->default('Active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('article_posts');
    }
};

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
        Schema::create('setting_website', function (Blueprint $table) {
            $table->id();
            $table->string('site_name');
            $table->string('favicon')->nullable();
            $table->string('logo')->nullable();
            $table->text('code')->nullable();
            $table->string('email');
            $table->string('contact');
            $table->string('location');
            $table->json('social_media')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('setting_website');
    }
};

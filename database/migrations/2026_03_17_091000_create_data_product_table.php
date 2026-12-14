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
        Schema::create('data_product', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('image_path');
            $table->enum('type', ['Pipe', 'Profile', 'System']);
            $table->string('model')->nullable();
            $table->string('material')->nullable();
            $table->string('purpose')->nullable();
            $table->string('colour');
            $table->longText('product_detail');
            $table->boolean('is_front')->default(false);
            $table->enum('status', ['Active', 'Not-Active'])->default('Active');
            $table->json('image_gallery')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_product');
    }
};

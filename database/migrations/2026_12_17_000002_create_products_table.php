<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('sku')->unique();
            $table->string('slug')->unique();
            $table->string('name_ar');
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->foreignId('subcategory_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->unsignedInteger('price');
            $table->string('unit_ar')->default('للوحدة');
            $table->string('badge_text')->nullable();
            $table->string('badge_variant')->nullable();
            $table->string('image');
            $table->text('short_desc_ar');
            $table->json('specs_json');
            $table->json('details_json');
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('stock')->default(25);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

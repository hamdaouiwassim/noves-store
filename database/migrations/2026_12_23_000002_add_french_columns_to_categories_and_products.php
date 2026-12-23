<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('name_fr')->nullable()->after('name_ar');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->string('name_fr')->nullable()->after('name_ar');
            $table->string('unit_fr')->nullable()->after('unit_ar');
            $table->text('short_desc_fr')->nullable()->after('short_desc_ar');
            $table->longText('description_fr')->nullable()->after('description_ar');
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('name_fr');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['name_fr', 'unit_fr', 'short_desc_fr', 'description_fr']);
        });
    }
};

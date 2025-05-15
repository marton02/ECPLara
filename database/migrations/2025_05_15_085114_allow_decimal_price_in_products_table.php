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
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('unit_price_hun',total:10, places:2)->nullable()->change();
            $table->decimal('sqm_price_hun',total:10, places:2)->nullable()->change();
            $table->decimal('unit_price_eng',total:10, places:2)->nullable()->change();
            $table->decimal('sqm_price_eng',total:10, places:2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->integer('unit_price_hun')->nullable()->change();
            $table->integer('sqm_price_hun')->nullable()->change();
            $table->integer('unit_price_eng')->nullable()->change();
            $table->integer('sqm_price_eng')->nullable()->change();
        });
    }
};

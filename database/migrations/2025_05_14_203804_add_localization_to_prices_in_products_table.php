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
            $table->renameColumn('unit_price','unit_price_hun');
            $table->renameColumn('sqm_price','sqm_price_hun');
            $table->integer('unit_price_eng')->nullable()->after('unit_price_hun');
            $table->integer('sqm_price_eng')->nullable()->after('sqm_price_hun');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->renameColumn('unit_price_hun','unit_price');
            $table->renameColumn('sqm_price_hun','sqm_price');
            $table->dropColumn(['unit_price_eng','sqm_price_eng']);
        });
    }
};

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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('thumbnail');
            $table->boolean('visible_hun')->default(false);
            $table->boolean('visible_eng')->default(false);
            $table->boolean('on_sale')->default(false);
            $table->boolean('discontinued')->default(false);
            $table->string('stock');
            $table->integer('unit_price');
            $table->integer('sqm_price');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

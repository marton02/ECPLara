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
        Schema::create('product_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name_hun');
            $table->string('name_eng');
            $table->text('subtitle_hun')->nullable(); // Nullable, as not all groups might have a description
            $table->text('subtitle_eng')->nullable(); // Nullable for the same reason as above
            $table->text('desc_hun')->nullable(); // Nullable, as not all groups might have a description
            $table->text('desc_eng')->nullable(); // Nullable for the same reason as above
            $table->integer('width')->nullable();
            $table->integer('height')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_groups');
    }
};

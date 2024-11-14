<?php

use App\Models\Accessory;
use App\Models\Page;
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
        Schema::create('accessory_page', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Accessory::class)->onDelete('cascade');
            $table->foreignIdFor(Page::class)->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accessory_page');
    }
};

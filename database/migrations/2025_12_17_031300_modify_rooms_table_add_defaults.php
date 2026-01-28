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
        Schema::table('rooms', function (Blueprint $table) {
            $table->string('room_type')->nullable()->change();
            $table->integer('square_feet')->default(0)->change();
            $table->integer('price_per_month')->default(0)->change();
            $table->boolean('is_available')->default(true)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->string('room_type')->change();
            $table->integer('square_feet')->change();
            $table->integer('price_per_month')->change();
            $table->boolean('is_available')->change();
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('cake_orders', function (Blueprint $table) {
            $table->id();
            $table->string('occasion');
            $table->json('tiers');
            $table->string('flavor');
            $table->string('dietary');
            $table->string('finish');
            $table->string('color_theme')->nullable();
            $table->boolean('has_message')->default(false);
            $table->string('message_text', 30)->nullable();
            $table->integer('candles_count')->default(0);
            $table->integer('subtotal_paise');
            $table->integer('gst_paise');
            $table->integer('total_paise');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('cake_orders');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');                         // e.g. Basic, Pro, Enterprise
            $table->string('slug')->unique();               // e.g. basic, pro, enterprise
            $table->decimal('price', 10, 2)->default(0);
            $table->integer('offline_days')->default(7);   // max offline grace days
            $table->integer('max_devices')->default(1);    // max concurrent devices
            $table->json('features')->nullable();           // feature flags JSON
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_plans');
    }
};

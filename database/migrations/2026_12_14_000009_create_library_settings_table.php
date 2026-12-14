<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('library_settings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('address');
            $table->string('phone', 50);
            $table->string('email');
            $table->string('opening_hours');
            $table->text('profile');
            $table->text('vision');
            $table->text('mission');
            $table->text('services');
            $table->unsignedInteger('max_books')->default(3);
            $table->unsignedInteger('loan_days')->default(7);
            $table->unsignedInteger('fine_per_day')->default(1000);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('library_settings');
    }
};

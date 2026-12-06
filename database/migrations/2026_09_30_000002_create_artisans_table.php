<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artisans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('shop_name');
            $table->string('slug')->unique();
            $table->text('bio')->nullable();
            $table->string('location')->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('photo')->nullable();
            $table->unsignedSmallInteger('years_experience')->default(0);
            $table->boolean('is_verified')->default(false);
            $table->timestamps();

            $table->index('is_verified');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artisans');
    }
};

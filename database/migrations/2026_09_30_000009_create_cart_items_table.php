<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cart_id')->constrained()->cascadeOnDelete();
            $table->enum('item_type', ['product', 'gift_box'])->default('product');
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('unit_price', 10, 2);

            $table->foreignId('box_size_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('box_style_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('personalization_option_id')->nullable()->constrained()->nullOnDelete();
            $table->text('personalization_text')->nullable();
            $table->string('personalization_photo')->nullable();
            $table->string('recipient_name')->nullable();
            $table->text('gift_message')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['cart_id', 'item_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};

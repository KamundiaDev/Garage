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
        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();

            // Link to invoice
            $table->foreignId('invoice_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // Type of item: 'spare' or 'service'
            $table->string('item_type');

            // Reference ID: service_job spare ID or service ID
            // $table->unsignedBigInteger('item_id');

            // Link to product if this item is a spare
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();

            // Description for labor/service lines or fallback
            $table->string('description')->nullable();

            // Quantity used
            $table->integer('quantity')->default(1);

            // Price per unit
            $table->decimal('price', 10, 2);

            // Subtotal = quantity * price
            $table->decimal('subtotal', 10, 2);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_items');
    }
};

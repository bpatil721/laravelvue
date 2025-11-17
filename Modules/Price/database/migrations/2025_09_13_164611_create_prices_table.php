<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Price\Models\Price;
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products');
            $table->decimal('regular_price', 10, 2)->nullable();
            $table->string('stripe_regular_price_id')->nullable();
            $table->tinyInteger('is_sale')->default(0)->nullable();
            $table->decimal('sale_price', 10, 2)->nullable();
            $table->string('stripe_sale_price_id')->nullable();
              
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prices');
    }
};

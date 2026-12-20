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
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('raw_material_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->decimal('quantity',10,2);
            $table->decimal('unit_price',10,2)->nullable();
            $table->enum('reference_type',[
                'purchase',
                'purchase_return',
                'production',
                'production_return',
                'adjustment',
                'opening',
                'waste',
                'sale',
                'usage'
            ]);
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->date('movement_date');
            $table->decimal('stock_before',10,2);
            $table->decimal('stock_after',10,2);
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(['raw_material_id', 'movement_date']);
            $table->index(['reference_type', 'reference_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};

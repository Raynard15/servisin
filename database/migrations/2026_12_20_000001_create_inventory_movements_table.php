<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_movements', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('catalog_item_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('work_order_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type', 30);
            $table->unsignedInteger('quantity');
            $table->unsignedInteger('stock_before');
            $table->unsignedInteger('stock_after');
            $table->string('note', 1000)->nullable();
            $table->timestamps();
            $table->index(['catalog_item_id', 'created_at']);
            $table->index(['work_order_id', 'type']);
        });

        DB::table('inventory_movements')->insertUsing(
            ['catalog_item_id', 'user_id', 'work_order_id', 'type', 'quantity', 'stock_before', 'stock_after', 'note', 'created_at', 'updated_at'],
            DB::table('catalog_items')->where('type', 'part')->where('stock', '>', 0)
                ->selectRaw("id, NULL, NULL, 'in', stock, 0, stock, 'Stok awal saat Fase 11 diterapkan.', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP")
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_movements');
    }
};

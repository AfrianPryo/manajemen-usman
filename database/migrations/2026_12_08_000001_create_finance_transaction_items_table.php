<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('finance_transaction_items')) {
            Schema::create('finance_transaction_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('finance_transaction_id')->constrained()->cascadeOnDelete();
                $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
                $table->string('product_name');
                $table->unsignedInteger('quantity');
                $table->decimal('unit_price', 15, 2)->unsigned();
                $table->timestamps();

                $table->index(['finance_transaction_id', 'product_id'], 'fti_tx_product_idx');
            });

            return;
        }

        if (! $this->hasIndex('finance_transaction_items', 'fti_tx_product_idx')) {
            Schema::table('finance_transaction_items', function (Blueprint $table) {
                $table->index(['finance_transaction_id', 'product_id'], 'fti_tx_product_idx');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('finance_transaction_items') && $this->hasIndex('finance_transaction_items', 'fti_tx_product_idx')) {
            Schema::table('finance_transaction_items', function (Blueprint $table) {
                $table->dropIndex('fti_tx_product_idx');
            });
        }

        Schema::dropIfExists('finance_transaction_items');
    }

    private function hasIndex(string $table, string $indexName): bool
    {
        if (DB::getDriverName() === 'sqlite') {
            return collect(DB::select("PRAGMA index_list(`{$table}`)"))
                ->contains(fn ($index) => $index->name === $indexName);
        }

        return DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$indexName]) !== [];
    }
};

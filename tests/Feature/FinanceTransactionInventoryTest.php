<?php

namespace Tests\Feature;

use App\Models\FinanceTransaction;
use App\Models\Product;
use App\Services\FinanceTransactionInventoryService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class FinanceTransactionInventoryTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->createTestSchema();
        DB::table('finance_transaction_items')->delete();
        DB::table('stock_movements')->delete();
        DB::table('finance_transactions')->delete();
        DB::table('products')->delete();
        DB::table('categories')->delete();
        DB::table('finance_categories')->delete();
        DB::table('units')->delete();
    }

    public function test_completed_product_sale_reduces_stock_and_records_a_movement(): void
    {
        [$transaction, $product] = $this->createSaleContext();

        app(FinanceTransactionInventoryService::class)->sync(
            $transaction,
            [$this->saleItem($product, 10)],
            null,
            null,
        );

        $this->assertSame(90, $product->fresh()->stock);
        $this->assertDatabaseHas('finance_transaction_items', [
            'finance_transaction_id' => $transaction->id,
            'product_id' => $product->id,
            'quantity' => 10,
        ]);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'type' => 'out',
            'quantity' => 10,
        ]);
    }

    public function test_pending_sale_changes_stock_only_when_completed_and_restores_it_when_cancelled(): void
    {
        [$transaction, $product] = $this->createSaleContext('pending');
        $service = app(FinanceTransactionInventoryService::class);
        $items = [$this->saleItem($product, 10)];

        $service->sync($transaction, $items, null, null);
        $this->assertSame(100, $product->fresh()->stock);

        $transaction->update(['status' => 'completed']);
        $service->sync($transaction, $items, 'pending', 'income');
        $this->assertSame(90, $product->fresh()->stock);

        $transaction->update(['status' => 'cancelled']);
        $service->sync($transaction, $items, 'completed', 'income');
        $this->assertSame(100, $product->fresh()->stock);
    }

    public function test_editing_a_completed_sale_adjusts_only_the_quantity_difference(): void
    {
        [$transaction, $product] = $this->createSaleContext();
        $service = app(FinanceTransactionInventoryService::class);

        $service->sync($transaction, [$this->saleItem($product, 10)], null, null);
        $service->sync($transaction, [$this->saleItem($product, 5)], 'completed', 'income');

        $this->assertSame(95, $product->fresh()->stock);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'type' => 'in',
            'quantity' => 5,
        ]);
    }

    public function test_sale_cannot_complete_when_available_stock_is_insufficient(): void
    {
        [$transaction, $product] = $this->createSaleContext();

        try {
            app(FinanceTransactionInventoryService::class)->sync(
                $transaction,
                [$this->saleItem($product, 101)],
                null,
                null,
            );
            $this->fail('An insufficient-stock sale should be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('form_sale_items', $exception->errors());
        }

        $this->assertSame(100, $product->fresh()->stock);
        $this->assertDatabaseCount('finance_transaction_items', 0);
        $this->assertDatabaseCount('stock_movements', 0);
    }

    private function createSaleContext(string $status = 'completed'): array
    {
        $unitId = DB::table('units')->insertGetId([
            'name' => 'Unit Test',
            'slug' => 'unit-test',
            'department' => 'PPLG',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $categoryId = DB::table('finance_categories')->insertGetId([
            'name' => 'Penjualan',
            'type' => 'income',
            'scope' => 'all',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $productCategoryId = DB::table('categories')->insertGetId([
            'unit_id' => $unitId,
            'name' => 'Produk',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $product = Product::create([
            'unit_id' => $unitId,
            'category_id' => $productCategoryId,
            'code' => 'PRD-001',
            'name' => 'Produk A',
            'unit_type' => 'pcs',
            'purchase_price' => 5000,
            'selling_price' => 10000,
            'stock' => 100,
            'min_stock' => 5,
        ]);

        $transaction = FinanceTransaction::create([
            'unit_id' => $unitId,
            'finance_category_id' => $categoryId,
            'reference_no' => 'TRX-TEST-001',
            'type' => 'income',
            'status' => $status,
            'payment_method' => 'cash',
            'amount' => 100000,
            'transaction_date' => now()->toDateString(),
        ]);

        return [$transaction, $product];
    }

    private function saleItem(Product $product, int $quantity): array
    {
        return [
            'product_id' => $product->id,
            'product_name' => $product->name,
            'quantity' => $quantity,
            'unit_price' => $product->selling_price,
        ];
    }

    private function createTestSchema(): void
    {
        if (! Schema::hasTable('units')) {
            Schema::create('units', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug');
                $table->string('department');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('unit_id');
                $table->string('name');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('finance_categories')) {
            Schema::create('finance_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('type');
                $table->string('scope');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('unit_id');
                $table->unsignedBigInteger('category_id');
                $table->string('code');
                $table->string('name');
                $table->string('unit_type');
                $table->unsignedBigInteger('purchase_price');
                $table->unsignedBigInteger('selling_price');
                $table->integer('stock');
                $table->integer('min_stock');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('finance_transactions')) {
            Schema::create('finance_transactions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('unit_id');
                $table->unsignedBigInteger('finance_category_id');
                $table->string('reference_no');
                $table->string('type');
                $table->string('status');
                $table->string('payment_method');
                $table->decimal('amount', 15, 2);
                $table->date('transaction_date');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('finance_transaction_items')) {
            $migration = require database_path('migrations/2026_12_08_000001_create_finance_transaction_items_table.php');
            $migration->up();
            $migration->up();
        }

        if (! Schema::hasTable('stock_movements')) {
            Schema::create('stock_movements', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('product_id');
                $table->string('type');
                $table->integer('quantity');
                $table->string('note')->nullable();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->timestamps();
            });
        }
    }
}

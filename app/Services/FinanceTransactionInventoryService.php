<?php

namespace App\Services;

use App\Models\FinanceTransaction;
use App\Models\FinanceTransactionItem;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FinanceTransactionInventoryService
{
    public function sync(
        FinanceTransaction $transaction,
        array $newItems,
        ?string $previousStatus,
        ?string $previousType,
        ?string $nextStatus = null,
        ?string $nextType = null,
    ): void {
        DB::transaction(function () use ($transaction, $newItems, $previousStatus, $previousType, $nextStatus, $nextType) {
            $transaction = FinanceTransaction::query()
                ->lockForUpdate()
                ->findOrFail($transaction->id);
            $existingItems = $transaction->items()->get();
            $previouslyApplied = $previousStatus === 'completed' && $previousType === 'income';
            $willBeApplied = ($nextStatus ?? $transaction->status) === 'completed'
                && ($nextType ?? $transaction->type) === 'income';

            $oldQuantities = $previouslyApplied
                ? $existingItems->whereNotNull('product_id')->groupBy('product_id')
                    ->map(fn ($items) => $items->sum('quantity'))
                : collect();

            $newQuantities = $willBeApplied
                ? collect($newItems)->filter(fn ($item) => ! empty($item['product_id']))
                    ->groupBy('product_id')->map(fn ($items) => $items->sum('quantity'))
                : collect();

            $requestedProductIds = collect($newItems)
                ->pluck('product_id')
                ->filter()
                ->all();
            $productIds = $oldQuantities->keys()
                ->merge($newQuantities->keys())
                ->merge($requestedProductIds)
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->sort()
                ->values();

            $products = Product::query()
                ->whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($newItems as $item) {
                if (empty($item['product_id'])) {
                    continue;
                }

                $product = $products->get((int) $item['product_id']);

                if (! $product || (int) $product->unit_id !== (int) $transaction->unit_id) {
                    throw ValidationException::withMessages([
                        'form_sale_items' => 'Produk yang dipilih tidak tersedia untuk Unit Usaha transaksi ini.',
                    ]);
                }
            }

            foreach ($productIds as $productId) {
                $product = $products->get($productId);
                $stockChange = (int) $oldQuantities->get($productId, 0)
                    - (int) $newQuantities->get($productId, 0);

                if ($product && $product->stock + $stockChange < 0) {
                    throw ValidationException::withMessages([
                        'form_sale_items' => "Stok {$product->name} tidak mencukupi. Tersedia {$product->stock} {$product->unit_type}.",
                    ]);
                }
            }

            foreach ($productIds as $productId) {
                $product = $products->get($productId);
                $stockChange = (int) $oldQuantities->get($productId, 0)
                    - (int) $newQuantities->get($productId, 0);

                if (! $product || $stockChange === 0) {
                    continue;
                }

                $product->stock += $stockChange;
                $product->save();

                StockMovement::create([
                    'product_id' => $product->id,
                    'type' => $stockChange > 0 ? 'in' : 'out',
                    'quantity' => abs($stockChange),
                    'note' => $stockChange < 0
                        ? "Penjualan {$transaction->reference_no}"
                        : "Pengembalian stok transaksi {$transaction->reference_no}",
                    'user_id' => auth()->id(),
                ]);
            }

            $transaction->items()->delete();

            foreach ($newItems as $item) {
                FinanceTransactionItem::create([
                    'finance_transaction_id' => $transaction->id,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['product_name'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                ]);
            }
        });
    }
}

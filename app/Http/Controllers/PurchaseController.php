<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePurchaseRequest;
use App\Models\Product;
use App\Models\Purchase;
use App\Services\PurchaseNumberService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class PurchaseController extends Controller
{
    public function index(): View
    {
        return view('purchases.index', [
            'purchases' => Purchase::query()->latest()->get(),
        ]);
    }

    public function create(): View
    {
        $products = Product::query()->orderBy('product_name')->get();

        return view('purchases.create', [
            'products' => $products,
            'productOptions' => $products->mapWithKeys(fn (Product $product) => [
                $product->id => [
                    'code' => $product->product_code,
                    'name' => $product->product_name,
                    'cost_price' => (float) $product->cost_price,
                    'stock' => $product->stock,
                ],
            ])->toArray(),
        ]);
    }

    public function store(StorePurchaseRequest $request, PurchaseNumberService $purchaseNumberService): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();

        try {
            $purchase = DB::transaction(function () use ($validated, $purchaseNumberService) {
                $details = collect($validated['details'])->values();
                $productIds = $details->pluck('product_id')->unique();
                $products = Product::query()
                    ->whereIn('id', $productIds)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $purchaseNumber = $purchaseNumberService->generate($validated['purchase_date']);
                $total = 0;
                $detailRows = [];

                foreach ($details as $detail) {
                    $product = $products->get((int) $detail['product_id']);
                    $qty = (int) $detail['qty'];
                    $costPrice = (float) $detail['cost_price'];
                    $amount = round($qty * $costPrice, 2);
                    $total += $amount;

                    $detailRows[] = [
                        'purchase_number' => $purchaseNumber,
                        'product_id' => $product->id,
                        'product_code' => $product->product_code,
                        'product_name' => $product->product_name,
                        'qty' => $qty,
                        'cost_price' => $costPrice,
                        'amount' => $amount,
                    ];
                }

                $purchase = Purchase::query()->create([
                    'purchase_number' => $purchaseNumber,
                    'purchase_date' => $validated['purchase_date'],
                    'supplier_name' => $validated['supplier_name'],
                    'notes' => $validated['notes'] ?? null,
                    'total' => $total,
                ]);

                $purchase->details()->createMany($detailRows);

                foreach ($details->groupBy('product_id') as $productId => $rows) {
                    $product = $products->get((int) $productId);
                    $incomingQty = (int) $rows->sum('qty');
                    $incomingAmount = $rows->sum(fn ($row) => (float) $row['qty'] * (float) $row['cost_price']);
                    $currentValue = (float) $product->stock * (float) $product->cost_price;
                    $newStock = $product->stock + $incomingQty;
                    $newCost = $newStock > 0 ? round(($currentValue + $incomingAmount) / $newStock, 2) : 0;

                    $product->update([
                        'stock' => $newStock,
                        'cost_price' => $newCost,
                    ]);
                }

                return $purchase;
            });

            if ($request->expectsJson()) {
                return $this->ajaxSuccess('Purchase has been created and stock has been updated.', route('purchases.show', $purchase));
            }

            return to_route('purchases.show', $purchase)->with('success', 'Purchase has been created and stock has been updated.');
        } catch (Throwable) {
            $message = 'Purchase could not be saved. Please try again.';

            return $request->expectsJson()
                ? $this->ajaxError($message, 500)
                : back()->withInput()->with('error', $message);
        }
    }

    public function show(Purchase $purchase): View
    {
        return view('purchases.show', [
            'purchase' => $purchase->load('details'),
        ]);
    }

    public function destroy(Purchase $purchase): JsonResponse|RedirectResponse
    {
        try {
            DB::transaction(function () use ($purchase) {
                $purchase->load('details');
                $productIds = $purchase->details->pluck('product_id')->unique();
                $products = Product::query()->whereIn('id', $productIds)->lockForUpdate()->get()->keyBy('id');

                foreach ($purchase->details->groupBy('product_id') as $productId => $rows) {
                    $product = $products->get((int) $productId);
                    $qtyToReverse = $rows->sum('qty');

                    if (! $product || $product->stock < $qtyToReverse) {
                        throw ValidationException::withMessages([
                            'purchase' => 'Purchase cannot be deleted because some purchased items have already been sold.',
                        ]);
                    }
                }

                foreach ($purchase->details->groupBy('product_id') as $productId => $rows) {
                    $product = $products->get((int) $productId);
                    $product->decrement('stock', $rows->sum('qty'));
                }

                $purchase->delete();

                foreach ($productIds as $productId) {
                    $this->recalculateProductCost((int) $productId);
                }
            });

            if (request()->expectsJson()) {
                return $this->ajaxSuccess('Purchase has been deleted and stock has been adjusted.', route('purchases.index'));
            }

            return to_route('purchases.index')->with('success', 'Purchase has been deleted and stock has been adjusted.');
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (Throwable) {
            $message = 'Purchase could not be deleted. Please try again.';

            return request()->expectsJson()
                ? $this->ajaxError($message, 500)
                : back()->with('error', $message);
        }
    }

    private function recalculateProductCost(int $productId): void
    {
        $summary = DB::table('purchase_details')
            ->where('product_id', $productId)
            ->selectRaw('COALESCE(SUM(qty), 0) as total_qty, COALESCE(SUM(amount), 0) as total_amount')
            ->first();

        $costPrice = $summary->total_qty > 0 ? round($summary->total_amount / $summary->total_qty, 2) : 0;

        Product::query()->whereKey($productId)->update(['cost_price' => $costPrice]);
    }
}

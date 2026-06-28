<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use App\Services\InvoiceNumberService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class TransactionController extends Controller
{
    public function index(): View
    {
        return view('transactions.index', [
            'transactions' => Transaction::query()->latest()->get(),
        ]);
    }

    public function create(): View
    {
        $customers = Customer::query()->orderBy('customer_name')->get();
        $products = Product::query()->orderBy('product_name')->get();

        return view('transactions.create', [
            'customers' => $customers,
            'products' => $products,
            'customerOptions' => $customers->mapWithKeys(fn (Customer $customer) => [
                $customer->id => [
                    'code' => $customer->customer_code,
                    'name' => $customer->customer_name,
                    'address' => collect([
                        $customer->full_address,
                        $customer->village,
                        $customer->district,
                        $customer->city,
                        $customer->province,
                        $customer->postal_code,
                    ])->filter()->implode(', '),
                ],
            ])->toArray(),
            'productOptions' => $products->mapWithKeys(fn (Product $product) => [
                $product->id => [
                    'code' => $product->product_code,
                    'name' => $product->product_name,
                    'price' => (float) $product->price,
                    'cost_price' => (float) $product->cost_price,
                    'stock' => $product->stock,
                ],
            ])->toArray(),
        ]);
    }

    public function store(StoreTransactionRequest $request, InvoiceNumberService $invoiceNumberService): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();

        try {
            $transaction = DB::transaction(function () use ($validated, $invoiceNumberService) {
                $customer = Customer::query()->findOrFail($validated['customer_id']);
                $details = collect($validated['details'])->values();
                $requiredStocks = $details->groupBy('product_id')->map(fn ($rows) => $rows->sum('qty'));
                $products = Product::query()
                    ->whereIn('id', $requiredStocks->keys())
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($requiredStocks as $productId => $requiredQty) {
                    $product = $products->get((int) $productId);

                    if (! $product || $product->stock < $requiredQty) {
                        throw ValidationException::withMessages([
                            'details' => 'Stock is insufficient for one or more selected products.',
                        ]);
                    }
                }

                $invoiceNumber = $invoiceNumberService->generate($validated['invoice_date']);
                $total = 0;
                $detailRows = [];

                foreach ($details as $detail) {
                    $product = $products->get((int) $detail['product_id']);
                    $price = (float) $detail['price'];
                    $disc1 = (float) ($detail['disc_1'] ?? 0);
                    $disc2 = (float) ($detail['disc_2'] ?? 0);
                    $disc3 = (float) ($detail['disc_3'] ?? 0);
                    $qty = (int) $detail['qty'];
                    $netPrice = $this->calculateNetPrice($price, $disc1, $disc2, $disc3);
                    $amount = round($netPrice * $qty, 2);
                    $costPrice = (float) $product->cost_price;
                    $costAmount = round($costPrice * $qty, 2);
                    $grossProfit = round($amount - $costAmount, 2);
                    $total += $amount;

                    $detailRows[] = [
                        'invoice_number' => $invoiceNumber,
                        'product_id' => $product->id,
                        'product_code' => $product->product_code,
                        'product_name' => $product->product_name,
                        'qty' => $qty,
                        'price' => $price,
                        'cost_price' => $costPrice,
                        'disc_1' => $disc1,
                        'disc_2' => $disc2,
                        'disc_3' => $disc3,
                        'net_price' => $netPrice,
                        'amount' => $amount,
                        'cost_amount' => $costAmount,
                        'gross_profit' => $grossProfit,
                    ];
                }

                $transaction = Transaction::query()->create([
                    'invoice_number' => $invoiceNumber,
                    'customer_id' => $customer->id,
                    'customer_code' => $customer->customer_code,
                    'customer_name' => $customer->customer_name,
                    'customer_address' => $this->formatCustomerAddress($customer),
                    'invoice_date' => $validated['invoice_date'],
                    'total' => $total,
                ]);

                $transaction->details()->createMany($detailRows);

                foreach ($requiredStocks as $productId => $requiredQty) {
                    $products->get((int) $productId)->decrement('stock', $requiredQty);
                }

                return $transaction;
            });

            if ($request->expectsJson()) {
                return $this->ajaxSuccess('Transaction has been created successfully.', route('transactions.show', $transaction));
            }

            return to_route('transactions.show', $transaction)->with('success', 'Transaction has been created successfully.');
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (Throwable) {
            $message = 'Transaction could not be saved. Please try again.';

            return $request->expectsJson()
                ? $this->ajaxError($message, 500)
                : back()->withInput()->with('error', $message);
        }
    }

    public function show(Transaction $transaction): View
    {
        return view('transactions.show', [
            'transaction' => $transaction->load('details'),
        ]);
    }

    public function destroy(Transaction $transaction): JsonResponse|RedirectResponse
    {
        try {
            DB::transaction(function () use ($transaction) {
                $transaction->load('details');
                $productIds = $transaction->details->pluck('product_id')->unique();
                $products = Product::query()->whereIn('id', $productIds)->lockForUpdate()->get()->keyBy('id');

                foreach ($transaction->details as $detail) {
                    $products->get($detail->product_id)?->increment('stock', $detail->qty);
                }

                $transaction->delete();
            });

            if (request()->expectsJson()) {
                return $this->ajaxSuccess('Transaction has been deleted and stock has been restored.', route('transactions.index'));
            }

            return to_route('transactions.index')->with('success', 'Transaction has been deleted and stock has been restored.');
        } catch (Throwable) {
            $message = 'Transaction could not be deleted. Please try again.';

            return request()->expectsJson()
                ? $this->ajaxError($message, 500)
                : back()->with('error', $message);
        }
    }

    private function calculateNetPrice(float $price, float $disc1, float $disc2, float $disc3): float
    {
        foreach ([$disc1, $disc2, $disc3] as $discount) {
            $price -= $price * ($discount / 100);
        }

        return round($price, 2);
    }

    private function formatCustomerAddress(Customer $customer): string
    {
        return collect([
            $customer->full_address,
            $customer->village,
            $customer->district,
            $customer->city,
            $customer->province,
            $customer->postal_code,
        ])->filter()->implode(', ');
    }
}

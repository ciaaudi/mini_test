<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('products.index', [
            'products' => Product::query()
                ->withCount(['transactionDetails', 'purchaseDetails'])
                ->latest()
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('products.create', [
            'product' => new Product,
        ]);
    }

    public function store(StoreProductRequest $request): JsonResponse|RedirectResponse
    {
        Product::query()->create($request->validated());

        if ($request->expectsJson()) {
            return $this->ajaxSuccess('Product has been created successfully.', route('products.index'));
        }

        return to_route('products.index')->with('success', 'Product has been created successfully.');
    }

    public function edit(Product $product): View
    {
        return view('products.edit', compact('product'));
    }

    public function update(UpdateProductRequest $request, Product $product): JsonResponse|RedirectResponse
    {
        $product->update($request->validated());

        if ($request->expectsJson()) {
            return $this->ajaxSuccess('Product has been updated successfully.', route('products.index'));
        }

        return to_route('products.index')->with('success', 'Product has been updated successfully.');
    }

    public function destroy(Product $product): JsonResponse|RedirectResponse
    {
        if ($product->transactionDetails()->exists()) {
            $message = 'Product cannot be deleted because it has been used in transaction details.';

            return request()->expectsJson()
                ? $this->ajaxError($message)
                : back()->with('error', $message);
        }

        if ($product->purchaseDetails()->exists()) {
            $message = 'Product cannot be deleted because it has been used in purchase details.';

            return request()->expectsJson()
                ? $this->ajaxError($message)
                : back()->with('error', $message);
        }

        try {
            $product->delete();

            if (request()->expectsJson()) {
                return $this->ajaxSuccess('Product has been deleted successfully.', route('products.index'));
            }

            return to_route('products.index')->with('success', 'Product has been deleted successfully.');
        } catch (Throwable) {
            $message = 'Product could not be deleted. Please try again.';

            return request()->expectsJson()
                ? $this->ajaxError($message, 500)
                : back()->with('error', $message);
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class CustomerController extends Controller
{
    public function index(): View
    {
        return view('customers.index', [
            'customers' => Customer::query()
                ->withCount('transactions')
                ->latest()
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('customers.create', [
            'customer' => new Customer,
        ]);
    }

    public function store(StoreCustomerRequest $request): JsonResponse|RedirectResponse
    {
        Customer::query()->create($request->validated());

        if ($request->expectsJson()) {
            return $this->ajaxSuccess('Customer has been created successfully.', route('customers.index'));
        }

        return to_route('customers.index')->with('success', 'Customer has been created successfully.');
    }

    public function edit(Customer $customer): View
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(UpdateCustomerRequest $request, Customer $customer): JsonResponse|RedirectResponse
    {
        $customer->update($request->validated());

        if ($request->expectsJson()) {
            return $this->ajaxSuccess('Customer has been updated successfully.', route('customers.index'));
        }

        return to_route('customers.index')->with('success', 'Customer has been updated successfully.');
    }

    public function destroy(Customer $customer): JsonResponse|RedirectResponse
    {
        if ($customer->transactions()->exists()) {
            $message = 'Customer cannot be deleted because it has been used in transactions.';

            return request()->expectsJson()
                ? $this->ajaxError($message)
                : back()->with('error', $message);
        }

        try {
            $customer->delete();

            if (request()->expectsJson()) {
                return $this->ajaxSuccess('Customer has been deleted successfully.', route('customers.index'));
            }

            return to_route('customers.index')->with('success', 'Customer has been deleted successfully.');
        } catch (Throwable) {
            $message = 'Customer could not be deleted. Please try again.';

            return request()->expectsJson()
                ? $this->ajaxError($message, 500)
                : back()->with('error', $message);
        }
    }
}

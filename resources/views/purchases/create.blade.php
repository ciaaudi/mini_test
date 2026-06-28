@extends('layouts.app')

@section('title', 'Create Purchase - Sales Inventory System')
@section('page_title', 'Create Purchase')
@section('page_description', 'Add stock through purchase details.')

@section('content')
    <form action="{{ route('purchases.store') }}" method="POST" id="purchaseForm" data-ajax-form>
        @csrf
        <div class="page-card mb-3">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="purchase_date" class="form-label required">Purchase Date</label>
                    <input type="date" name="purchase_date" id="purchase_date" class="form-control @error('purchase_date') is-invalid @enderror" value="{{ old('purchase_date', now()->toDateString()) }}" required>
                    @error('purchase_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-8">
                    <label for="supplier_name" class="form-label required">Supplier Name</label>
                    <input type="text" name="supplier_name" id="supplier_name" class="form-control @error('supplier_name') is-invalid @enderror" value="{{ old('supplier_name') }}" required>
                    @error('supplier_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea name="notes" id="notes" rows="2" class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                    @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <div class="page-card">
            <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
                <h2 class="h5 mb-0">Purchase Details</h2>
                <button type="button" class="btn btn-outline-primary" id="addPurchaseRow">
                    <i class="bi bi-plus-lg"></i> Add Product
                </button>
            </div>

            <div class="table-responsive">
                <table class="table align-middle" id="purchaseDetailTable">
                    <thead>
                        <tr>
                            <th style="min-width: 260px;">Product</th>
                            <th>Code</th>
                            <th class="text-end">Current Stock</th>
                            <th class="text-end" style="min-width: 120px;">Qty</th>
                            <th class="text-end" style="min-width: 150px;">Cost Price</th>
                            <th class="text-end">Amount</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                    <tfoot>
                        <tr>
                            <th colspan="5" class="text-end">Total</th>
                            <th class="text-end" id="purchaseGrandTotal">Rp 0.00</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-3">
                <a href="{{ route('purchases.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Save Purchase
                </button>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
    @php
        $oldPurchaseDetails = old('details') ?: [
            [
                'product_id' => '',
                'qty' => 1,
                'cost_price' => 0,
            ],
        ];
    @endphp
    <script>
        const products = @json($productOptions);
        const oldPurchaseDetails = @json($oldPurchaseDetails);

        function money(value) {
            return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'IDR' }).format(value).replace('IDR', 'Rp');
        }

        function productOptions(selectedId) {
            let html = '<option value="">Select Product</option>';
            Object.entries(products).forEach(([id, product]) => {
                html += `<option value="${id}" ${String(selectedId) === String(id) ? 'selected' : ''}>${product.code} - ${product.name}</option>`;
            });
            return html;
        }

        function addPurchaseRow(detail = {}) {
            const index = $('#purchaseDetailTable tbody tr').length;
            const row = $(`
                <tr>
                    <td><select class="form-select product-select" name="details[${index}][product_id]" required>${productOptions(detail.product_id || '')}</select></td>
                    <td class="product-code text-nowrap">-</td>
                    <td class="product-stock text-end">0</td>
                    <td><input type="number" min="1" class="form-control text-end qty-input" name="details[${index}][qty]" value="${detail.qty || 1}" required></td>
                    <td><input type="number" min="0" step="0.01" class="form-control text-end cost-input" name="details[${index}][cost_price]" value="${detail.cost_price || 0}" required></td>
                    <td class="amount text-end">Rp 0.00</td>
                    <td class="text-end"><button type="button" class="btn btn-sm btn-outline-danger remove-row" title="Remove Product"><i class="bi bi-x-lg"></i></button></td>
                </tr>
            `);

            $('#purchaseDetailTable tbody').append(row);
            refreshPurchaseRow(row);
        }

        function reindexPurchaseRows() {
            $('#purchaseDetailTable tbody tr').each((rowIndex, row) => {
                $(row).find('select, input').each((_, input) => {
                    input.name = input.name.replace(/details\[\d+\]/, `details[${rowIndex}]`);
                });
            });
        }

        function refreshPurchaseRow(row) {
            const product = products[row.find('.product-select').val()];

            if (product) {
                row.find('.product-code').text(product.code);
                row.find('.product-stock').text(product.stock);
                const costInput = row.find('.cost-input');
                if (Number(costInput.val()) === 0) {
                    costInput.val(product.cost_price);
                }
            } else {
                row.find('.product-code').text('-');
                row.find('.product-stock').text('0');
            }

            const qty = Number(row.find('.qty-input').val()) || 0;
            const costPrice = Number(row.find('.cost-input').val()) || 0;
            row.find('.amount').text(money(qty * costPrice));
            refreshPurchaseTotal();
        }

        function refreshPurchaseTotal() {
            let total = 0;
            $('#purchaseDetailTable tbody tr').each((_, row) => {
                const $row = $(row);
                total += (Number($row.find('.qty-input').val()) || 0) * (Number($row.find('.cost-input').val()) || 0);
            });
            $('#purchaseGrandTotal').text(money(total));
        }

        $(document).on('change', '#purchaseDetailTable .product-select', function () { refreshPurchaseRow($(this).closest('tr')); });
        $(document).on('input', '#purchaseDetailTable .qty-input, #purchaseDetailTable .cost-input', function () { refreshPurchaseRow($(this).closest('tr')); });
        $(document).on('click', '#purchaseDetailTable .remove-row', function () {
            $(this).closest('tr').remove();
            reindexPurchaseRows();
            refreshPurchaseTotal();
        });
        $('#addPurchaseRow').on('click', () => addPurchaseRow());

        oldPurchaseDetails.forEach((detail) => addPurchaseRow(detail));
    </script>
@endpush

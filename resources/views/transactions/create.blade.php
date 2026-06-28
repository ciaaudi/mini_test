@extends('layouts.app')

@section('title', 'Create Transaction - Sales Inventory System')
@section('page_title', 'Create Transaction')
@section('page_description', 'Create a sales invoice with customer and product snapshots.')

@section('content')
    <form action="{{ route('transactions.store') }}" method="POST" id="transactionForm" data-ajax-form>
        @csrf
        <div class="page-card mb-3">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="customer_id" class="form-label required">Customer</label>
                    <select name="customer_id" id="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
                        <option value="">Select Customer</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>
                                {{ $customer->customer_code }} - {{ $customer->customer_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('customer_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="invoice_date" class="form-label required">Invoice Date</label>
                    <input type="date" name="invoice_date" id="invoice_date" class="form-control @error('invoice_date') is-invalid @enderror" value="{{ old('invoice_date', now()->toDateString()) }}" required>
                    @error('invoice_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <div class="border rounded p-3 bg-light" id="customerSnapshot">
                        <div class="text-muted">Select a customer to display snapshot information.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-card">
            <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
                <h2 class="h5 mb-0">Product Details</h2>
                <button type="button" class="btn btn-outline-primary" id="addDetailRow">
                    <i class="bi bi-plus-lg"></i> Add Product
                </button>
            </div>

            <div class="table-responsive">
                <table class="table align-middle" id="detailTable">
                    <thead>
                        <tr>
                            <th style="min-width: 240px;">Product</th>
                            <th>Code</th>
                            <th class="text-end">Stock</th>
                            <th class="text-end" style="min-width: 100px;">Qty</th>
                            <th class="text-end" style="min-width: 140px;">Price</th>
                            <th class="text-end" style="min-width: 90px;">Disc 1 %</th>
                            <th class="text-end" style="min-width: 90px;">Disc 2 %</th>
                            <th class="text-end" style="min-width: 90px;">Disc 3 %</th>
                            <th class="text-end">Net Price</th>
                            <th class="text-end">Amount</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                    <tfoot>
                        <tr>
                            <th colspan="9" class="text-end">Total</th>
                            <th class="text-end" id="grandTotal">Rp 0.00</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-3">
                <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Save Transaction
                </button>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
    @php
        $oldDetails = old('details') ?: [
            [
                'product_id' => '',
                'qty' => 1,
                'price' => 0,
                'disc_1' => 0,
                'disc_2' => 0,
                'disc_3' => 0,
            ],
        ];
    @endphp
    <script>
        const customers = @json($customerOptions);
        const products = @json($productOptions);

        const oldDetails = @json($oldDetails);

        function money(value) {
            return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'IDR' }).format(value).replace('IDR', 'Rp');
        }

        function calculateNetPrice(price, disc1, disc2, disc3) {
            [disc1, disc2, disc3].forEach((discount) => {
                price -= price * (discount / 100);
            });

            return Math.round(price * 100) / 100;
        }

        function productOptions(selectedId) {
            let html = '<option value="">Select Product</option>';
            Object.entries(products).forEach(([id, product]) => {
                html += `<option value="${id}" ${String(selectedId) === String(id) ? 'selected' : ''}>${product.code} - ${product.name}</option>`;
            });
            return html;
        }

        function addRow(detail = {}) {
            const index = $('#detailTable tbody tr').length;
            const row = $(`
                <tr>
                    <td><select class="form-select product-select" name="details[${index}][product_id]" required>${productOptions(detail.product_id || '')}</select></td>
                    <td class="product-code text-nowrap">-</td>
                    <td class="product-stock text-end">0</td>
                    <td><input type="number" min="1" class="form-control text-end qty-input" name="details[${index}][qty]" value="${detail.qty || 1}" required></td>
                    <td><input type="number" min="0" step="0.01" class="form-control text-end price-input" name="details[${index}][price]" value="${detail.price || 0}" required></td>
                    <td><input type="number" min="0" max="100" step="0.01" class="form-control text-end disc-input" name="details[${index}][disc_1]" value="${detail.disc_1 || 0}"></td>
                    <td><input type="number" min="0" max="100" step="0.01" class="form-control text-end disc-input" name="details[${index}][disc_2]" value="${detail.disc_2 || 0}"></td>
                    <td><input type="number" min="0" max="100" step="0.01" class="form-control text-end disc-input" name="details[${index}][disc_3]" value="${detail.disc_3 || 0}"></td>
                    <td class="net-price text-end">Rp 0.00</td>
                    <td class="amount text-end">Rp 0.00</td>
                    <td class="text-end"><button type="button" class="btn btn-sm btn-outline-danger remove-row" title="Remove Product"><i class="bi bi-x-lg"></i></button></td>
                </tr>
            `);

            $('#detailTable tbody').append(row);
            refreshRow(row);
        }

        function reindexRows() {
            $('#detailTable tbody tr').each((rowIndex, row) => {
                $(row).find('select, input').each((_, input) => {
                    input.name = input.name.replace(/details\[\d+\]/, `details[${rowIndex}]`);
                });
            });
        }

        function refreshCustomer() {
            const customer = customers[$('#customer_id').val()];

            if (!customer) {
                $('#customerSnapshot').html('<div class="text-muted">Select a customer to display snapshot information.</div>');
                return;
            }

            $('#customerSnapshot').html(`
                <div class="row g-2">
                    <div class="col-md-3"><strong>Customer Code</strong><br>${customer.code}</div>
                    <div class="col-md-3"><strong>Customer Name</strong><br>${customer.name}</div>
                    <div class="col-md-6"><strong>Address</strong><br>${customer.address}</div>
                </div>
            `);
        }

        function refreshRow(row) {
            const product = products[row.find('.product-select').val()];

            if (product) {
                row.find('.product-code').text(product.code);
                row.find('.product-stock').text(product.stock);
                const priceInput = row.find('.price-input');
                if (Number(priceInput.val()) === 0) {
                    priceInput.val(product.price);
                }
            } else {
                row.find('.product-code').text('-');
                row.find('.product-stock').text('0');
            }

            const qty = Number(row.find('.qty-input').val()) || 0;
            const price = Number(row.find('.price-input').val()) || 0;
            const discounts = row.find('.disc-input').map((_, input) => Number(input.value) || 0).get();
            const netPrice = calculateNetPrice(price, discounts[0], discounts[1], discounts[2]);
            const amount = netPrice * qty;

            row.find('.net-price').text(money(netPrice));
            row.find('.amount').text(money(amount));
            refreshTotal();
        }

        function refreshTotal() {
            let total = 0;
            $('#detailTable tbody tr').each((_, row) => {
                const $row = $(row);
                const qty = Number($row.find('.qty-input').val()) || 0;
                const price = Number($row.find('.price-input').val()) || 0;
                const discounts = $row.find('.disc-input').map((_, input) => Number(input.value) || 0).get();
                total += calculateNetPrice(price, discounts[0], discounts[1], discounts[2]) * qty;
            });
            $('#grandTotal').text(money(total));
        }

        $(document).on('change', '#customer_id', refreshCustomer);
        $(document).on('change', '.product-select', function () { refreshRow($(this).closest('tr')); });
        $(document).on('input', '.qty-input, .price-input, .disc-input', function () { refreshRow($(this).closest('tr')); });
        $(document).on('click', '.remove-row', function () {
            $(this).closest('tr').remove();
            reindexRows();
            refreshTotal();
        });
        $('#addDetailRow').on('click', () => addRow());

        oldDetails.forEach((detail) => addRow(detail));
        refreshCustomer();
    </script>
@endpush

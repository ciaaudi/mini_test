<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $this->clearOperationalData();
            $this->seedUsers();
            $products = $this->seedProducts();
            $customers = $this->seedCustomers();

            $this->seedPurchases($products);
            $this->seedTransactions($products, $customers);
        });
    }

    private function clearOperationalData(): void
    {
        TransactionDetail::query()->delete();
        Transaction::query()->delete();
        PurchaseDetail::query()->delete();
        Purchase::query()->delete();
        Product::query()->delete();
        Customer::query()->delete();
    }

    private function seedUsers(): void
    {
        $users = [
            [
                'name' => 'System Administrator',
                'email' => 'admin@example.com',
                'role' => 'admin',
                'is_active' => true,
                'password' => 'password',
            ],
            [
                'name' => 'Sales Supervisor',
                'email' => 'sales@example.com',
                'role' => 'staff',
                'is_active' => true,
                'password' => 'password',
            ],
            [
                'name' => 'Inventory Officer',
                'email' => 'inventory@example.com',
                'role' => 'staff',
                'is_active' => true,
                'password' => 'password',
            ],
        ];

        foreach ($users as $user) {
            User::query()->updateOrCreate(['email' => $user['email']], $user);
        }
    }

    private function seedProducts(): array
    {
        $products = [
            ['code' => 'PRD001', 'name' => 'Lenovo ThinkPad X1 Carbon Gen 12', 'price' => 23500000],
            ['code' => 'PRD002', 'name' => 'Dell Latitude 7440 Business Laptop', 'price' => 19800000],
            ['code' => 'PRD003', 'name' => 'Apple MacBook Air M3 13 Inch', 'price' => 18900000],
            ['code' => 'PRD004', 'name' => 'LG UltraFine 27 Inch Monitor', 'price' => 4200000],
            ['code' => 'PRD005', 'name' => 'Logitech MX Master 3S Mouse', 'price' => 1650000],
            ['code' => 'PRD006', 'name' => 'Keychron K8 Pro Mechanical Keyboard', 'price' => 1850000],
            ['code' => 'PRD007', 'name' => 'Anker USB-C Docking Station 11-in-1', 'price' => 2450000],
            ['code' => 'PRD008', 'name' => 'Samsung T7 Shield SSD 1TB', 'price' => 1950000],
            ['code' => 'PRD009', 'name' => 'APC Back-UPS 1200VA', 'price' => 3150000],
            ['code' => 'PRD010', 'name' => 'Ubiquiti UniFi U6 Pro Access Point', 'price' => 3450000],
            ['code' => 'PRD011', 'name' => 'Synology DS224+ NAS', 'price' => 6800000],
            ['code' => 'PRD012', 'name' => 'Seagate IronWolf 4TB NAS HDD', 'price' => 1850000],
            ['code' => 'PRD013', 'name' => 'TP-Link JetStream 24-Port Switch', 'price' => 3950000],
            ['code' => 'PRD014', 'name' => 'Jabra Evolve2 65 Headset', 'price' => 2850000],
            ['code' => 'PRD015', 'name' => 'Microsoft 365 Business Standard License', 'price' => 210000],
            ['code' => 'PRD016', 'name' => 'Windows 11 Pro License', 'price' => 3250000],
            ['code' => 'PRD017', 'name' => 'Epson EcoTank L3250 Printer', 'price' => 2850000],
            ['code' => 'PRD018', 'name' => 'Logitech Brio 4K Webcam', 'price' => 2950000],
        ];

        $result = [];

        foreach ($products as $product) {
            $result[$product['code']] = Product::query()->create([
                'product_code' => $product['code'],
                'product_name' => $product['name'],
                'price' => $product['price'],
                'cost_price' => 0,
                'stock' => 0,
            ]);
        }

        return $result;
    }

    private function seedCustomers(): array
    {
        $customers = [
            ['code' => 'CUST001', 'name' => 'PT Nusantara Digital Solusi', 'address' => 'Jl. Jenderal Sudirman Kav. 52', 'province' => 'DKI Jakarta', 'city' => 'South Jakarta', 'district' => 'Setiabudi', 'village' => 'Senayan', 'postal' => '12190'],
            ['code' => 'CUST002', 'name' => 'CV Maju Teknologi Indonesia', 'address' => 'Jl. Asia Afrika No. 25', 'province' => 'West Java', 'city' => 'Bandung', 'district' => 'Sumur Bandung', 'village' => 'Braga', 'postal' => '40111'],
            ['code' => 'CUST003', 'name' => 'PT Sentra Data Prima', 'address' => 'Jl. HR Muhammad No. 88', 'province' => 'East Java', 'city' => 'Surabaya', 'district' => 'Sukomanunggal', 'village' => 'Pradahkalikendal', 'postal' => '60189'],
            ['code' => 'CUST004', 'name' => 'PT Garuda Retail Mandiri', 'address' => 'Jl. Gajah Mada No. 14', 'province' => 'Central Java', 'city' => 'Semarang', 'district' => 'Semarang Tengah', 'village' => 'Kembangsari', 'postal' => '50133'],
            ['code' => 'CUST005', 'name' => 'Yayasan Cipta Edukasi', 'address' => 'Jl. Kaliurang KM 7', 'province' => 'DI Yogyakarta', 'city' => 'Sleman', 'district' => 'Ngaglik', 'village' => 'Sinduharjo', 'postal' => '55581'],
            ['code' => 'CUST006', 'name' => 'PT Borneo Infrastruktur Teknologi', 'address' => 'Jl. Ahmad Yani No. 109', 'province' => 'East Kalimantan', 'city' => 'Balikpapan', 'district' => 'Balikpapan Selatan', 'village' => 'Damai Bahagia', 'postal' => '76114'],
            ['code' => 'CUST007', 'name' => 'Klinik Medika Sejahtera', 'address' => 'Jl. Diponegoro No. 41', 'province' => 'Bali', 'city' => 'Denpasar', 'district' => 'Denpasar Barat', 'village' => 'Dauh Puri', 'postal' => '80113'],
            ['code' => 'CUST008', 'name' => 'PT Sulawesi Logistik Terpadu', 'address' => 'Jl. AP Pettarani No. 73', 'province' => 'South Sulawesi', 'city' => 'Makassar', 'district' => 'Panakkukang', 'village' => 'Masale', 'postal' => '90231'],
            ['code' => 'CUST009', 'name' => 'PT Andalas Finance Group', 'address' => 'Jl. Imam Bonjol No. 19', 'province' => 'North Sumatra', 'city' => 'Medan', 'district' => 'Medan Polonia', 'village' => 'Madras Hulu', 'postal' => '20152'],
            ['code' => 'CUST010', 'name' => 'Hotel Arunika Grand', 'address' => 'Jl. Pemuda No. 101', 'province' => 'Riau Islands', 'city' => 'Batam', 'district' => 'Batam Kota', 'village' => 'Teluk Tering', 'postal' => '29461'],
        ];

        $result = [];

        foreach ($customers as $customer) {
            $result[$customer['code']] = Customer::query()->create([
                'customer_code' => $customer['code'],
                'customer_name' => $customer['name'],
                'full_address' => $customer['address'],
                'province' => $customer['province'],
                'city' => $customer['city'],
                'district' => $customer['district'],
                'village' => $customer['village'],
                'postal_code' => $customer['postal'],
            ]);
        }

        return $result;
    }

    private function seedPurchases(array $products): void
    {
        $purchases = [
            ['date' => now()->subDays(38), 'supplier' => 'PT Metrodata Electronics Tbk', 'notes' => 'Initial stock for laptop and productivity devices.', 'items' => [
                ['code' => 'PRD001', 'qty' => 12, 'cost' => 19800000],
                ['code' => 'PRD002', 'qty' => 10, 'cost' => 16600000],
                ['code' => 'PRD003', 'qty' => 8, 'cost' => 16250000],
                ['code' => 'PRD004', 'qty' => 18, 'cost' => 3320000],
            ]],
            ['date' => now()->subDays(30), 'supplier' => 'PT Synnex Metrodata Indonesia', 'notes' => 'Peripheral replenishment for corporate orders.', 'items' => [
                ['code' => 'PRD005', 'qty' => 45, 'cost' => 1160000],
                ['code' => 'PRD006', 'qty' => 34, 'cost' => 1280000],
                ['code' => 'PRD007', 'qty' => 22, 'cost' => 1725000],
                ['code' => 'PRD008', 'qty' => 30, 'cost' => 1350000],
                ['code' => 'PRD014', 'qty' => 16, 'cost' => 2050000],
                ['code' => 'PRD018', 'qty' => 12, 'cost' => 2210000],
            ]],
            ['date' => now()->subDays(23), 'supplier' => 'PT Ingram Micro Indonesia', 'notes' => 'Network infrastructure stock-in.', 'items' => [
                ['code' => 'PRD009', 'qty' => 15, 'cost' => 2380000],
                ['code' => 'PRD010', 'qty' => 24, 'cost' => 2520000],
                ['code' => 'PRD011', 'qty' => 10, 'cost' => 5100000],
                ['code' => 'PRD012', 'qty' => 38, 'cost' => 1325000],
                ['code' => 'PRD013', 'qty' => 14, 'cost' => 2860000],
            ]],
            ['date' => now()->subDays(14), 'supplier' => 'PT Astrindo Senayasa', 'notes' => 'Second batch with updated purchase prices.', 'items' => [
                ['code' => 'PRD001', 'qty' => 6, 'cost' => 20150000],
                ['code' => 'PRD004', 'qty' => 10, 'cost' => 3400000],
                ['code' => 'PRD007', 'qty' => 12, 'cost' => 1690000],
                ['code' => 'PRD015', 'qty' => 180, 'cost' => 157500],
                ['code' => 'PRD016', 'qty' => 18, 'cost' => 2450000],
            ]],
            ['date' => now()->subDays(8), 'supplier' => 'PT Bhinneka Mentari Dimensi', 'notes' => 'Printer and office collaboration devices.', 'items' => [
                ['code' => 'PRD017', 'qty' => 20, 'cost' => 2180000],
                ['code' => 'PRD018', 'qty' => 10, 'cost' => 2150000],
                ['code' => 'PRD005', 'qty' => 20, 'cost' => 1145000],
                ['code' => 'PRD006', 'qty' => 14, 'cost' => 1260000],
            ]],
            ['date' => now()->subDays(3), 'supplier' => 'PT Tech Data Advanced Solutions', 'notes' => 'Fast-moving stock replenishment.', 'items' => [
                ['code' => 'PRD008', 'qty' => 18, 'cost' => 1380000],
                ['code' => 'PRD010', 'qty' => 10, 'cost' => 2580000],
                ['code' => 'PRD012', 'qty' => 24, 'cost' => 1310000],
                ['code' => 'PRD015', 'qty' => 120, 'cost' => 155000],
            ]],
        ];

        foreach ($purchases as $index => $purchase) {
            $purchaseNumber = $this->documentNumber('PO', $purchase['date'], $index + 1);
            $total = collect($purchase['items'])->sum(fn ($item) => $item['qty'] * $item['cost']);

            $purchaseModel = Purchase::query()->create([
                'purchase_number' => $purchaseNumber,
                'purchase_date' => $purchase['date']->toDateString(),
                'supplier_name' => $purchase['supplier'],
                'notes' => $purchase['notes'],
                'total' => $total,
            ]);

            foreach ($purchase['items'] as $item) {
                $product = $products[$item['code']];
                $amount = $item['qty'] * $item['cost'];

                PurchaseDetail::query()->create([
                    'purchase_id' => $purchaseModel->id,
                    'purchase_number' => $purchaseNumber,
                    'product_id' => $product->id,
                    'product_code' => $product->product_code,
                    'product_name' => $product->product_name,
                    'qty' => $item['qty'],
                    'cost_price' => $item['cost'],
                    'amount' => $amount,
                ]);

                $currentValue = (float) $product->stock * (float) $product->cost_price;
                $newStock = $product->stock + $item['qty'];
                $product->update([
                    'stock' => $newStock,
                    'cost_price' => round(($currentValue + $amount) / $newStock, 2),
                ]);
            }
        }
    }

    private function seedTransactions(array $products, array $customers): void
    {
        $transactions = [
            ['date' => now()->subDays(20), 'customer' => 'CUST001', 'items' => [
                ['code' => 'PRD001', 'qty' => 2, 'price' => 23500000, 'd1' => 3, 'd2' => 0, 'd3' => 0],
                ['code' => 'PRD004', 'qty' => 4, 'price' => 4200000, 'd1' => 5, 'd2' => 0, 'd3' => 0],
                ['code' => 'PRD007', 'qty' => 3, 'price' => 2450000, 'd1' => 0, 'd2' => 0, 'd3' => 0],
            ]],
            ['date' => now()->subDays(18), 'customer' => 'CUST003', 'items' => [
                ['code' => 'PRD011', 'qty' => 2, 'price' => 6800000, 'd1' => 4, 'd2' => 0, 'd3' => 0],
                ['code' => 'PRD012', 'qty' => 8, 'price' => 1850000, 'd1' => 2, 'd2' => 0, 'd3' => 0],
                ['code' => 'PRD013', 'qty' => 2, 'price' => 3950000, 'd1' => 0, 'd2' => 0, 'd3' => 0],
            ]],
            ['date' => now()->subDays(15), 'customer' => 'CUST005', 'items' => [
                ['code' => 'PRD002', 'qty' => 3, 'price' => 19800000, 'd1' => 6, 'd2' => 2, 'd3' => 0],
                ['code' => 'PRD005', 'qty' => 12, 'price' => 1650000, 'd1' => 7, 'd2' => 0, 'd3' => 0],
                ['code' => 'PRD006', 'qty' => 12, 'price' => 1850000, 'd1' => 7, 'd2' => 0, 'd3' => 0],
                ['code' => 'PRD015', 'qty' => 60, 'price' => 210000, 'd1' => 10, 'd2' => 0, 'd3' => 0],
            ]],
            ['date' => now()->subDays(12), 'customer' => 'CUST006', 'items' => [
                ['code' => 'PRD009', 'qty' => 4, 'price' => 3150000, 'd1' => 0, 'd2' => 0, 'd3' => 0],
                ['code' => 'PRD010', 'qty' => 8, 'price' => 3450000, 'd1' => 3, 'd2' => 0, 'd3' => 0],
                ['code' => 'PRD018', 'qty' => 4, 'price' => 2950000, 'd1' => 5, 'd2' => 0, 'd3' => 0],
            ]],
            ['date' => now()->subDays(9), 'customer' => 'CUST007', 'items' => [
                ['code' => 'PRD003', 'qty' => 2, 'price' => 18900000, 'd1' => 4, 'd2' => 0, 'd3' => 0],
                ['code' => 'PRD014', 'qty' => 5, 'price' => 2850000, 'd1' => 5, 'd2' => 0, 'd3' => 0],
                ['code' => 'PRD017', 'qty' => 3, 'price' => 2850000, 'd1' => 0, 'd2' => 0, 'd3' => 0],
            ]],
            ['date' => now()->subDays(6), 'customer' => 'CUST004', 'items' => [
                ['code' => 'PRD004', 'qty' => 6, 'price' => 4200000, 'd1' => 3, 'd2' => 0, 'd3' => 0],
                ['code' => 'PRD005', 'qty' => 10, 'price' => 1650000, 'd1' => 5, 'd2' => 2, 'd3' => 0],
                ['code' => 'PRD008', 'qty' => 8, 'price' => 1950000, 'd1' => 0, 'd2' => 0, 'd3' => 0],
            ]],
            ['date' => now()->subDays(4), 'customer' => 'CUST008', 'items' => [
                ['code' => 'PRD010', 'qty' => 6, 'price' => 3450000, 'd1' => 4, 'd2' => 0, 'd3' => 0],
                ['code' => 'PRD013', 'qty' => 3, 'price' => 3950000, 'd1' => 2, 'd2' => 0, 'd3' => 0],
                ['code' => 'PRD016', 'qty' => 4, 'price' => 3250000, 'd1' => 0, 'd2' => 0, 'd3' => 0],
            ]],
            ['date' => now()->subDays(2), 'customer' => 'CUST010', 'items' => [
                ['code' => 'PRD001', 'qty' => 1, 'price' => 23500000, 'd1' => 0, 'd2' => 0, 'd3' => 0],
                ['code' => 'PRD006', 'qty' => 8, 'price' => 1850000, 'd1' => 4, 'd2' => 0, 'd3' => 0],
                ['code' => 'PRD015', 'qty' => 80, 'price' => 210000, 'd1' => 8, 'd2' => 0, 'd3' => 0],
            ]],
        ];

        foreach ($transactions as $index => $transaction) {
            $customer = $customers[$transaction['customer']];
            $invoiceNumber = $this->documentNumber('INV', $transaction['date'], $index + 1);
            $total = 0;
            $detailRows = [];

            foreach ($transaction['items'] as $item) {
                $product = $products[$item['code']]->refresh();
                $netPrice = $this->calculateNetPrice($item['price'], $item['d1'], $item['d2'], $item['d3']);
                $amount = round($netPrice * $item['qty'], 2);
                $costAmount = round((float) $product->cost_price * $item['qty'], 2);
                $total += $amount;

                $detailRows[] = [
                    'invoice_number' => $invoiceNumber,
                    'product_id' => $product->id,
                    'product_code' => $product->product_code,
                    'product_name' => $product->product_name,
                    'qty' => $item['qty'],
                    'price' => $item['price'],
                    'cost_price' => $product->cost_price,
                    'disc_1' => $item['d1'],
                    'disc_2' => $item['d2'],
                    'disc_3' => $item['d3'],
                    'net_price' => $netPrice,
                    'amount' => $amount,
                    'cost_amount' => $costAmount,
                    'gross_profit' => round($amount - $costAmount, 2),
                ];

                $product->decrement('stock', $item['qty']);
            }

            $transactionModel = Transaction::query()->create([
                'invoice_number' => $invoiceNumber,
                'customer_id' => $customer->id,
                'customer_code' => $customer->customer_code,
                'customer_name' => $customer->customer_name,
                'customer_address' => $this->formatCustomerAddress($customer),
                'invoice_date' => $transaction['date']->toDateString(),
                'total' => $total,
            ]);

            foreach ($detailRows as $row) {
                $transactionModel->details()->create($row);
            }
        }
    }

    private function documentNumber(string $prefix, mixed $date, int $number): string
    {
        return sprintf('%s/%s/%04d', $prefix, $date->format('ym'), $number);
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

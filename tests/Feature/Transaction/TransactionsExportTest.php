<?php

namespace Tests\Feature\Transaction;

use App\Exports\TransactionsExport;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Maatwebsite\Excel\Excel;
use Maatwebsite\Excel\Facades\Excel as ExcelFacade;
use Tests\TestCase;

class TransactionsExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_export_contains_headings_and_mapped_transaction_columns(): void
    {
        Carbon::setTestNow('2026-10-05 12:00:00');
        $user = User::factory()->create(['name' => 'Kasir Uji']);

        $transaction = Transaction::create([
            'user_id' => $user->id,
            'invoice' => 'INV-EXPORT-0001',
            'transaction_date' => '2026-10-05',
            'total' => 150000,
            'bayar' => 150000,
            'kembalian' => 0,
            'payment_method' => 'cash',
        ]);

        TransactionDetail::create([
            'transaction_id' => $transaction->id,
            'product_name' => 'Produk Uji',
            'variant_name' => 'Varian Uji',
            'harga_modal' => 100000,
            'harga_jual' => 150000,
            'qty' => 1,
            'subtotal' => 150000,
        ]);

        try {
            $csv = ExcelFacade::raw(
                new TransactionsExport('today'),
                Excel::CSV
            );
        } finally {
            Carbon::setTestNow();
        }

        $rows = array_map('str_getcsv', array_filter(explode("\n", trim($csv))));

        $this->assertSame([
            ['DATE', 'CASHIER', 'ITEMS', 'PAYMENT METHOD', 'INVOICE', 'TOTAL'],
            ['2026-10-05', 'Kasir Uji', '1', 'cash', 'INV-EXPORT-0001', '150000'],
        ], $rows);
    }
}

<?php

namespace Tests\Feature\Transaction;

use App\Livewire\Transaction\History;
use App\Models\Transaction;
use App\Models\User;
use Barryvdh\DomPDF\PDF as DomPdfInstance;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Mockery;
use Tests\TestCase;

class HistoryFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_filter_selection_updates_the_livewire_component_immediately(): void
    {
        Livewire::test(History::class)
            ->assertSeeHtml('wire:model.live="filterBy"');
    }

    public function test_last_month_filter_only_returns_transactions_from_the_previous_calendar_month(): void
    {
        Carbon::setTestNow('2026-10-04 12:00:00');

        $user = User::factory()->create();

        Transaction::create([
            'user_id' => $user->id,
            'invoice' => 'PREVIOUS-MONTH',
            'transaction_date' => '2026-09-15',
            'total' => 100,
            'bayar' => 100,
            'kembalian' => 0,
            'payment_method' => 'cash',
        ]);

        Transaction::create([
            'user_id' => $user->id,
            'invoice' => 'SAME-MONTH-LAST-YEAR',
            'transaction_date' => '2025-09-15',
            'total' => 100,
            'bayar' => 100,
            'kembalian' => 0,
            'payment_method' => 'cash',
        ]);

        try {
            Livewire::test(History::class)
                ->set('filterBy', 'last-month')
                ->assertSee('PREVIOUS-MONTH')
                ->assertDontSee('SAME-MONTH-LAST-YEAR');
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_pdf_export_applies_the_selected_today_filter(): void
    {
        Carbon::setTestNow('2026-10-04 12:00:00');

        $user = User::factory()->create();

        foreach ([
            ['TODAY-TRANSACTION', '2026-10-04'],
            ['YESTERDAY-TRANSACTION', '2026-10-03'],
        ] as [$invoice, $date]) {
            Transaction::create([
                'user_id' => $user->id,
                'invoice' => $invoice,
                'transaction_date' => $date,
                'total' => 100,
                'bayar' => 100,
                'kembalian' => 0,
                'payment_method' => 'cash',
            ]);
        }

        $pdf = Mockery::mock(DomPdfInstance::class);
        $pdf->shouldReceive('loadView')
            ->once()
            ->with('transactions.pdf', Mockery::on(function (array $data) {
                return $data['transactions']->pluck('invoice')->all() === ['TODAY-TRANSACTION'];
            }))
            ->andReturnSelf();
        $pdf->shouldReceive('output')->once()->andReturn('%PDF');
        app()->instance('dompdf.wrapper', $pdf);

        try {
            Livewire::test(History::class)
                ->set('filterBy', 'today')
                ->call('exportPdf');
        } finally {
            Carbon::setTestNow();
        }
    }
}

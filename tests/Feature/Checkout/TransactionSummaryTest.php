<?php

namespace Tests\Feature\Checkout;

use App\Livewire\Checkout\TransactionSummary;
use Tests\TestCase;

class TransactionSummaryTest extends TestCase
{
    public function test_entering_payment_calculates_change_without_rewriting_the_input_value(): void
    {
        $component = new TransactionSummary();
        $component->grandTotal = 30;
        $component->payment = '50';
        $component->updatedPayment($component->payment);

        $this->assertSame('50', $component->payment);
        $this->assertSame(20, $component->change);
    }

    public function test_clearing_payment_keeps_the_input_empty_and_resets_change(): void
    {
        $component = new TransactionSummary();
        $component->grandTotal = 30;
        $component->payment = '';

        $component->updatedPayment('');

        $this->assertSame('', $component->payment);
        $this->assertSame(0, $component->change);
    }
}

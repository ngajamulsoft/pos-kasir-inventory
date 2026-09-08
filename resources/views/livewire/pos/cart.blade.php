<div>
    <div id="invoiceList">
        @forelse($cart['products'] as $productId => $details)
            <div class="invoice-item">
                
                <p class="invoice-name">{{ $details->first()['detail']->product->name }}</p>
                    @foreach($details as $item)
                    <div class="invoice-variant">
                        <div class="d-flex align-items-center gap-2">
                            <div class="variant-count fw-bold">
                                {{ $item['qty'] }}
                            </div>
                            <span class="variant-name">{{ $item['detail']->variant->name }}</span>

                            <button wire:click="removeFromCart({{ $item['detail']->id }})" type="button" class="btn btn-filter btn-sm fw-bold">-</button>
                            <button wire:click="incrementAddCart({{ $item['detail']->id }})" type="button" class="btn btn-filter btn-sm fw-bold">+</button>
                        </div>

                        <div class="price">
                            <span class="fw-bold" style="color:#F0562D;">
                                Rp.{{ number_format($item['subtotal'], 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                    @endforeach

            </div>
        @empty
            <p>Data kosong</p>
        @endforelse
    </div>
    <div class="summary-box">
        <p class="fw-bold mb-2" style="font-size: .85rem;color:#1F2937;">Payment Summary</p>
        <div class="summary-row">
            <span>Sub Total</span>
            <span>Rp.{{ number_format($totalCart, 0, ',', '.') }}</span>
        </div>
        <div class="summary-row">
                <span>Discount</span>
                <span>Rp. 0</span>
       
        </div>
        <hr class="my-2" style="border-color:#1F2937;">
        <div class="summary-row summary-total">
            <span>Total Payment</span>
            <span>Rp.{{ number_format($grandTotal, 0, ',', '.') }}</span>
        </div>
    </div>
    <p class="fw-bold mt-3" style="font-size: .85rem;color:#1F2937;">Payment Method</p>
    <div class="d-flex gap-3 mb-3">
        <button wire:click="selectPayment('cash')" type="button" class="{{ $paymentMethods == 'cash' ? 'payment-icon active' : 'payment-icon' }}">
            <i class="fa fa-money me-2"></i>
            <span class="fw-bold">Cash</span>
        </button>

        <button wire:click="selectPayment('qris')" type="button" class="{{ $paymentMethods == 'qris' ? 'payment-icon active' : 'payment-icon' }}">
            <i class="fa fa-barcode me-2"></i>
            <span class="fw-bold">Qris</span>
        </button>
    </div>
    @if ($cart['products']->isNotEmpty())
        <a href="{{ route('checkout.pembayaran.index') }}" class="btn btn-filter w-100">Proses Pembayaran</a>
    @else
        <button type="button" class="btn btn-filter disabled w-100" disabled>Proses Pembayaran</button>
    @endif
</div>

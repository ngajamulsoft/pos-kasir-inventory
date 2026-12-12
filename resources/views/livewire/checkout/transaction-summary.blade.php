<div class="card rounded-4 shadow-sm">
    <div class="card-body">
        <div class="summary-box">
            <p class="fw-bold mb-2" style="font-size: .85rem;color:#1F2937;">Transaction Summary</p>
            <div class="summary-row">
                <span>No Invoice</span>
                <span>{{ $invoiceNumber }}</span>
            </div>
            <div class="summary-row">
                <span>Tanggal Transaksi</span>
                <span>{{ $tanggal_transaksi }}</span>
            </div>
            <div class="summary-row">
                <span>Payment Method</span>
                <span>{{ strtoupper($paymentMethods) }}</span>
            </div>
            <div class="summary-row">
                <span>Total Items</span>
                <span>{{ $cartCount }}</span>
            </div>
            <div class="summary-row">
                <span>Sub Total</span>
                <span class="fw-bold">Rp.{{ number_format($totalCart, 0, ',', '.') }}</span>
            </div>
            <div class="summary-row">
                    <span>Discount</span>
                    <span>Rp.{{ number_format($discount, 0, ',', '.') }}</span>
           
            </div>
            <hr class="my-2" style="border-color:#1F2937;">
            <div class="summary-row summary-total">
                <span>Total Payment</span>
                <span>Rp.{{ number_format($grandTotal, 0, ',', '.') }}</span>
            </div>
            <div class="summary-row summary-total text-primary d-flex align-items-center">
                <span>Payment (Dibayar)</span>
                <span  class="d-flex align-items-center gap-2"> Rp.
                    <input wire:model.live.debounce.300ms="payment" id="payment" type="number" class="form-control text-end fw-bold text-primary" placeholder="Input Payment" 
                    @disabled($this->cartEmpty)
                    />
                </span>
            </div>
            <div class="summary-row summary-total text-danger">
                <span>Change (Kembalian)</span>
                <span>Rp.{{ number_format($change, 0, ',', '.') }}</span>
            </div>
            
            @if($payment < $grandTotal || $cartCount == 0)
                <button 
                class="btn btn-danger w-100 mt-3" disabled
                
                >Complete Transaction</button>
            @else
                <button wire:click="completeTransaction" class="btn btn-success w-100 mt-3"
                @disabled($this->cartEmpty)
                >Complete Transaction</button>
            @endif
            

                
            

            
        

        
        </div>
    </div>
</div>
<script>
    // const paymentInput = document.getElementById('payment');

    // paymentInput.addEventListener('input', function () {
    //     let value = this.value.replace(/\D/g, '');

    //     this.value = value
    //         ? new Intl.NumberFormat('id-ID').format(value)
    //         : '';
    // });


</script>
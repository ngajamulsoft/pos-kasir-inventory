<div>
@if($transaction)
    
        <div class="card mt-3">
           <div class="card-body">
            <div class="summary-box">

                <h5 class="card-title d-flex justify-content-center">Nota Transaksi</h5>
                <hr class="my-2" style="border:none; border-top:2px dashed #000;">
                <div class="d-flex justify-content-center">
                    <img src="{{ asset('assets/img/logo.svg') }}" alt="" class="image-fluid " style="width: 50px;">
                </div>
                <h5 class="mt-2 d-flex justify-content-center">Kedai Thaitea Lumajang</h5>
            
                <hr class="my-2" style="border:none; border-top:2px dashed #000;">
                <p class="d-flex justify-content-center">
                Invoice :
                {{ $transaction->invoice }}
                </p>
                <div class="d-flex fw-bold border-bottom pb-2">
                    <div class="flex-grow-1">Produk</div>
                    <div style="width:50px" class="text-center">Qty</div>
                    <div style="width:90px" class="text-end">Total</div>
                </div>

                @foreach($transaction->transaction_details as $detail)
                <div class="d-flex py-2 border-bottom">
                    <div class="flex-grow-1">{{ $detail->product_name }}</div>
                    <div style="width:50px" class="text-center">{{ $detail->qty }}</div>
                    <div style="width:90px" class="text-end">
                        {{ number_format($detail->subtotal) }}
                    </div>
                </div>
                @endforeach
                <hr class="my-2" style="border:none; border-top:2px dashed #000;">

                <h5>
                Total :
                Rp {{ number_format($transaction->total) }}
                </h5>
                <hr class="my-2" style="border:none; border-top:2px dashed #000;">
                <p>

                    Dibayar :
                    Rp {{ number_format($transaction->bayar) }}
                </p>

                <p>

                    Kembali :
                    Rp {{ number_format($transaction->kembalian) }}
                </p>

                @if($notaMessage)
                    <div class="alert alert-{{ $notaMessageType }}" role="alert">
                        {{ $notaMessage }}
                    </div>
                @endif

                <button
                wire:click="closeNota"
                class="btn btn-primary w-100 mt-3">
                <i class="fa fa-plus"></i>
                Transaksi Baru

                </button>
                <button type="button" data-toggle="modal" data-target="#kirimWA" class="btn btn-success w-100 mt-3">
                    <i class="fa fa-whatsapp"></i>
                    Kirim via Whatsap
                </button>
                <!-- Modal -->
                <div class="modal fade" id="kirimWA">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Modal title</h5>
                                <button id="btnCloseModal" type="button" class="close" data-dismiss="modal"><span>&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                 <label for="phoneNumber">Nomor WhatsApp</label>
                                <input
                                    type="text"
                                    id="phoneNumber"
                                    class="form-control"
                                    wire:model="phoneNumber"
                                    placeholder="contoh: 6281234567890"
                                >
                                @error('phoneNumber')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>
                            <div class="modal-footer">
                                <button wire:click="closeNota"
                                type="button" class="btn btn-secondary" data-dismiss="modal">
                                    <i class="fa fa-plus"></i>
                                    Transaksi Baru
                                </button>
                                <button wire:click="kirimNotaKeWa" wire:loading.attr="disabled" wire:target="kirimNotaKeWa" type="button" class="btn btn-success">
                                    <i class="fa fa-whatsapp"></i>
                                    <span wire:loading.remove wire:target="kirimNotaKeWa">Kirim Whatsapp</span>
                                    <span wire:loading wire:target="kirimNotaKeWa">Memproses...</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            
           </div>
        </div>

@endif
</div>
<script>

document.addEventListener('livewire:init', () => {


    // Event print nota
    Livewire.on('print-nota', (event) => {

        let text = `

KEDAI ANDA

Invoice:
${event.invoice}


Terima Kasih


        `;


        printNota(text);

    });



    // Event tutup modal
    Livewire.on('close-wa-modal', () => {

        setTimeout(() => {

            document.getElementById('btnCloseModal').click();

        }, 500);

    });


});

</script>
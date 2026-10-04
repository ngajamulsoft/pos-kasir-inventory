<?php

namespace App\Livewire\Checkout;

use App\Models\Transaction;
use Carbon\Carbon;
use Livewire\Component;
use App\Facades\Cart as FacadesCart;
use App\Models\ProductDetail;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Attributes\Computed;
class TransactionSummary extends Component
{
    public $invoiceNumber;
    public $totalCart = 0;
    public $discount = 0;
    public $paymentMethods = 'cash';
    public $cartCount = 0;
    public $payment = 0;
    public $change = 0;
    public $grandTotal = 0;
    public $tanggal_transaksi;
    
    public function mount(){
        $cart = FacadesCart::get();

        if(empty($cart['invoice_number'])){
            $cart['invoice_number'] = $this->generateInvoice();
            FacadesCart::set($cart);
        }
        $this->tanggal_transaksi = $this->cart['tanggal_transaksi'] ?? Carbon::today()->format('Y-m-d');
        $this->invoiceNumber = $cart['invoice_number'];
        $this->paymentMethods = $cart['payment_method'] ?? 'cash';
        $this->calculateGrandTotal();


        
    }
    public function generateInvoice(){
        $date = Carbon::now()->format('Y-m-d');

        $lastTransaction = Transaction::whereDate('created_at',today())
            ->latest('id')
            ->first();
        if($lastTransaction){
            $lastNumber = (int) substr($lastTransaction->invoice, -4);
            $newNumber = str_pad($lastNumber + 1,4,'0',STR_PAD_LEFT);
        }else{
            $newNumber='0001';
        }

        return "INV-{$date}-{$newNumber}";
    }

    public function calculateGrandTotal(){
        $cart = FacadesCart::get();
        $totalCart = collect($cart['products'])->sum('harga_jual');
        $this->totalCart = $totalCart;
        $this->grandTotal = $this->totalCart - $this->discount;
        $this->cartCount = count($cart['products']);
    }
    public function render()
    {
        return view('livewire.checkout.transaction-summary');
    }

    public function updatedPayment($payment)
    {
        $this->change = max(0, (int) $payment - $this->grandTotal);

    }


    public function completeTransaction()
    {

        $cart = FacadesCart::get();
        $invoice_number = $cart['invoice_number'];
        $dataTransaction = [
            'user_id' => Auth::id(),
            'invoice' => $invoice_number,
            'transaction_date' => $cart['tanggal_transaksi'],
            'total' => $this->grandTotal,
            'bayar' => (int) $this->payment,
            'kembalian' => $this->change,
            'payment_method' => $this->paymentMethods
        ];

        $transaction = Transaction::create($dataTransaction);
        if($transaction){
            $productDetails = collect($cart['products'])
                ->groupBy('id')
                ->map(function($items){
                    $detail = $items->first();
                    $detail->qty = $items->count();
                    return $detail;
                });
            foreach($productDetails as $item){
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_name' => $item->product->name,
                    'variant_name' => $item->variant->name,
                    'harga_modal' => $item->harga_modal,
                    'harga_jual' => $item->harga_jual,
                    'qty' => $item->qty,
                    'subtotal' => $item->harga_jual * $item->qty
                ]);
            }
            //bersihkan cart
            FacadesCart::clear();
            //update cart ke navbar
            $this->dispatch('updateCart');
            //kosongkan input payment
            $this->payment = 0;

            // menyimpan transactionId di session
            session()->put('last_transaction_id',$transaction->id);

            //tampilkan nota transaksi
            $this->dispatch(
                'show-nota',
                transactionId: $transaction->id,                
                );
        }
    }

    public function getCartEmptyProperty()
    {
        return
                count(FacadesCart::get()['products']??[]) == 0;   
            
    }

    // #[Computed]
    // public function cartEmpty()
    // {
    //     return empty($this->cart);
    // }


}

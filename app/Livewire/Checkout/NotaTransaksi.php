<?php

namespace App\Livewire\Checkout;

use App\Helpers\Toast;
use App\Models\Transaction;
use Livewire\Component;
use Livewire\Attributes\On;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class NotaTransaksi extends Component
{
    public $transaction = null;
    public $phoneNumber = '';
    public $notaMessage = null;
    public $notaMessageType = 'success';

    public function mount(){
        $transactionId = session('last_transaction_id');

        if($transactionId) {
            $this->loadTransaction($transactionId);

        }
    }

    #[On('show-nota')]
    public function showNota($transactionId)
    {
        session()->put('last_transaction_id',$transactionId);
        $this->loadTransaction($transactionId);
    }

    public function loadTransaction($transactionId)
    {
        $this->transaction = Transaction::with('transaction_details')->find($transactionId);
    }
    public function render()
    {
        return view('livewire.checkout.nota-transaksi');
    }

    public function closeNota()
    {
        session()->forget('last_transaction_id');
        $this->transaction = null;
        $this->redirectRoute('pos.transaksi.index');
    }

        public function kirimNotaKeWa()
        {
            $this->validate([
                'phoneNumber' => ['required', 'regex:/^628[0-9]{8,13}$/'],
            ]);

            // ambil transaksi terakhir
            $transaction = Transaction::with('transaction_details')
                ->where('id',session('last_transaction_id'))
                ->firstOrFail();

            //panggil method kirim pdf ke wa

            $this->kirimNotakeWaProcess($transaction,$this->phoneNumber);
        }

        public function kirimNotaKeWaProcess($transaction,$phoneNumber)
        {
            // render blade nota jadi pdf
            $pdf = Pdf::loadView('pdf.nota',['transaction'=>$transaction])->output();

            // simpan file pdf
            $filename = 'nota-' .$transaction->invoice . '.pdf';
            $path = 'nota/' .$filename;

            $stored = Storage::disk('public')->put($path, $pdf);

            if (!$stored) {
                throw new \RuntimeException('Nota PDF gagal disimpan.');
            }

            // upload ke wa cloud api
            $token = config('services.whatsapp.token');
            $phoneNumberId = config('services.whatsapp.phone_number_id');
            $apiVersion = config('services.whatsapp.api_version', 'v20.0');

            if (!$token || !$phoneNumberId) {
                Toast::error($this, 'Konfigurasi WhatsApp API belum lengkap.');
                return;
            }

            $upload = Http::withToken($token)
                ->attach('file',$pdf,$filename)
                ->post("https://graph.facebook.com/{$apiVersion}/{$phoneNumberId}/media", [
                        'messaging_product' => 'whatsapp',
                        'type' => 'application/pdf',
                    ]);

            if (!$upload->successful() || !$upload->json('id')) {
                Log::error('WhatsApp media upload failed', [
                    'status' => $upload->status(),
                    'response' => $upload->json(),
                ]);
                if ($upload->status() === 401) {
                    Toast::error($this, 'Token WhatsApp Cloud API tidak valid.');
                } else {
                    Toast::error($this, 'PDF gagal diunggah ke WhatsApp.');
                }
                return;
            }

            $mediaId = $upload->json('id');

            $sentMessage = Http::withToken($token)->post("https://graph.facebook.com/{$apiVersion}/{$phoneNumberId}/messages", [
                'messaging_product' => 'whatsapp',
                'to' => $phoneNumber,
                'type' => 'document',
                'document' => [
                    'id' => $mediaId,
                    'filename' => $filename,
                ],
            ]);

            if($sentMessage->successful()) {
                Toast::success($this, 'Nota Berhasil Dikirim.');
            } else {
                Log::error('WhatsApp message send failed', [
                    'status' => $sentMessage->status(),
                    'response' => $sentMessage->json(),
                    'recipient' => $phoneNumber,
                ]);
                Toast::error($this, 'WhatsApp gagal mengirim nota.');
                return;
            }

            // trigger close modal
            $this->dispatch('close-wa-modal');
        }

}



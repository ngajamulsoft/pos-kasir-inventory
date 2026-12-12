<?php

namespace App\Livewire\Inventory;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use App\Models\Purchase as ModelPurchase;
use App\Helpers\Toast;
use App\Models\RawMaterial;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

#[Layout('layouts.app')]
class Purchase extends Component
{
    public $number = '';
    public $supplier_id='';
    public $purchase_date;
    public $payment_methods = 'cash';
    public $status = 'paid';
    public $total = 0;
    public $notes = '';
    public $purchaseItems = [];
    
    public $quantity = 0;
    public $unit_price = 0;
    public $subtotal = 0;

    public $itemSearch = [];

    // table
    use WithPagination;
    public $search = '';
    public $paginate = 10;
    protected $paginationTheme = 'bootstrap';

    // modal state
    public $showModal = false;
    public $purchaseId = null;
    public $mode = 'create';

    public function mount(){
        
        $this->purchaseItems[] = [
            'raw_material_id' => '',
            'quantity' => '',
            'unit_price' => '',
            'subtotal' => '',
            'unit' => '',
        ];
        

    }

    public function addPurchaseItem()
    {
        $this->purchaseItems[] = [
            'raw_material_id' => '',
            'quantity' => '',
            'unit_price' => '',
            'subtotal' => '',
            'unit' => '',
        ];
    }

    public function removePurchaseItem($index)
    {
        unset($this->purchaseItems[$index]);
        $this->purchaseItems = array_values($this->purchaseItems);
        if(count($this->purchaseItems)==0){
            $this->addPurchaseItem();
        }
    }

    public function updatedItemSearch($value, $index)
    {
        $material = RawMaterial::where('name', $value)->first();
        if ($material) {
            $this->purchaseItems[$index]['raw_material_id'] = $material->id;
            $this->purchaseItems[$index]['unit'] = $material->unit;
        }
    }

    

    public function updatedPurchaseItems($value, $key): void
    {
        $parts = explode('.', $key, 2);

        if (count($parts) !== 2) {
            return;
        }

        [$index, $field] = $parts;

        if (! in_array($field, ['quantity', 'unit_price'], true)) {
            return;
        }

        $this->calculateSubtotal((int) $index);
    }

    public function calculateSubtotal($index)
    {
        $quantity = (float)($this->purchaseItems[$index]['quantity'] ?? 0);
        $unit_price = (float)($this->purchaseItems[$index]['unit_price'] ?? 0);
        $this->purchaseItems[$index]['subtotal'] = $quantity * $unit_price;
        $this->calculateTotal();
    }



    public function calculateTotal()
    {
        $this->total = collect($this->purchaseItems)->sum('subtotal');
    }
    public function render()
    {
        return view('livewire.inventory.purchase', [
            'purchases' => $this->getPurchases()->paginate($this->paginate),
            'suppliers' => Supplier::where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name']), // ← Langsung kirim, jangan simpan ke $this->suppliers
            'statuses' => ModelPurchase::$STATUS,
            'paymentMethods' => ModelPurchase::$PAYMENT,
            'rawMaterials' => RawMaterial::orderBy('name')->get(),
        ]);
    }

    private function getPurchases()
    {
        return ModelPurchase::search($this->search)
            ->latest();
    }

    public function updatedSearch()
    {
        $this->resetPage(); // Reset ke halaman 1 saat search berubah
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->mode = 'create';
        $this->showModal = true;
        $this->purchase_date = Carbon::today()->format('Y-m-d');

        $this->number = $this->generatePO();

        
    }

    public function openEdit($id)
    {
        $this->resetForm();
        $this->mode = 'edit';
        $this->loadPurchase($id);
        $this->showModal = true;
    }
    public function openDetail($id)
    {
        // $this->resetForm();
        $this->mode = 'detail';
        $this->loadPurchase($id);
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->purchaseId = null;
        $this->resetValidation();
    }
    public function loadPurchase($id)
    {
        $purchase = ModelPurchase::with([
            'purchaseItems.rawMaterial',
            'supplier',
            'user',
        ])->findOrFail($id);
        $this->purchaseId = $purchase->id;
        $this->number = $purchase->number;
        $this->purchase_date = $purchase->purchase_date;
        $this->payment_methods = $purchase->payment_method;
        $this->status = $purchase->status;
        $this->total = $purchase->total;
        $this->notes = $purchase->notes;

    }

    public function generatePO(){
        $date = Carbon::now()->format('Y-m-d');
        $lastPurchase = ModelPurchase::whereDate('created_at',today())
            ->latest('id')
            ->first();
        if($lastPurchase){
            $lastNumber = (int) substr($lastPurchase->number,-4);
            $newNumber = str_pad($lastNumber + 1,4,'0',STR_PAD_LEFT);
        }else{
            $newNumber = '0001';
        }
        return "PO-{$date}-{$newNumber}";
    }

    public function resetForm()
    {
        $this->reset(['total']);
        $this->resetValidation();
    }

    public function store(){
        $this->validate([
            'number' => 'required|string|max:255|unique:purchases,number',
            'supplier_id' => 'required|exists:suppliers,id',
            'purchase_date' => 'required|date',
            'payment_methods' => 'required|string',
            'status' => 'required|string',
            'total' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
            'purchaseItems' => 'required|array|min:1',
            'purchaseItems.*.raw_material_id' => 'required|exists:raw_materials,id',
            'purchaseItems.*.quantity' => 'required|numeric|min:1',
            'purchaseItems.*.unit_price' => 'required|numeric|min:0',
        ],[
            'purchaseItems.*.raw_material_id.required' => 'Bahan baku wajib diisi.',
            'purchaseItems.*.raw_material_id.exists' => 'Bahan baku yang dipilih tidak valid.',
            'purchaseItems.*.quantity.required' => 'Quantity wajib diisi.',
            'purchaseItems.*.quantity.numeric' => 'Quantity harus berupa angka.',
            'purchaseItems.*.quantity.min' => 'Quantity harus minimal 1.',
            'purchaseItems.*.unit_price.required' => 'Harga satuan wajib diisi.',
            'purchaseItems.*.unit_price.numeric' => 'Harga satuan harus berupa angka.',
            'purchaseItems.*.unit_price.min' => 'Harga satuan harus minimal 0.',
        ]);

        $rawMaterials = collect($this->purchaseItems)->pluck('raw_material_id');
        if($rawMaterials->duplicates()->isNotEmpty()){
            $this->addError('purchaseItems', 'Bahan baku tidak boleh duplikat.');
            Toast::error($this, 'Bahan baku tidak boleh duplikat.');
            return;

        }

        DB::transaction(function(){

            $purchase = ModelPurchase::create([
                'number' => $this->number,
                'supplier_id' => $this->supplier_id,
                'supplier_name' => Supplier::find($this->supplier_id)->name,
                'purchase_date' => $this->purchase_date,
                'payment_method' => $this->payment_methods,
                'status' => $this->status,
                'total' => $this->total,
                'notes' => $this->notes,
                'user_id' => Auth::user()->id,

            ]);

            foreach($this->purchaseItems as $item){
                $purchase->purchaseItems()->create([
                    'purchase_id' => $purchase->id,
                    'raw_material_id' => $item['raw_material_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['subtotal'],
                    'created_at' => Carbon::now(),
                ]);
            }
            Toast::success($this, 'Data pembelian berhasil disimpan.');
            $this->closeModal();
        });
        
    }


}

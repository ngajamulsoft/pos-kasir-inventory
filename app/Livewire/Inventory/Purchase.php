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
use Illuminate\Database\Eloquent\Builder;

#[Layout('layouts.app')]
class Purchase extends Component
{
    public $number = '';
    public $supplier_id='';
    public $purchase_date;
    public $supplier_name = '';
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
    public $filterBy = 'this-month';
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
        
        $this->filterBy = 'this-month';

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
            'purchases' => $this->filteredPurchaseQuery()->paginate($this->paginate),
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
        $this->supplier_id = $purchase->supplier_id;
        $this->supplier_name = $purchase->supplier_name;
        $this->purchase_date = $purchase->purchase_date;
        $this->payment_methods = $purchase->payment_method;
        $this->status = $purchase->status;
        $this->total = $purchase->total;
        $this->notes = $purchase->notes;
        $this->loadPurchaseItems($purchase->id);

    }

    public function loadPurchaseItems($purchaseId)
    {
        
        $purchaseItems = ModelPurchase::findOrFail($purchaseId)
            ->purchaseItems()
            ->with('rawMaterial')
            ->get()
            ->map(function ($item) {
                return [
                    'raw_material_id' => $item->raw_material_id,
                    'raw_material_name' => $item->rawMaterial->name ?? '',
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'subtotal' => $item->subtotal,
                    'unit' => $item->rawMaterial->unit ?? '',
                ];
            })
            ->toArray();

        $this->purchaseItems = $purchaseItems;
        $this->itemSearch = array_column($purchaseItems, 'raw_material_name');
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
        $this->reset(['supplier_id',
        'total',
        'notes',
        'purchase_date',
        'payment_methods',
        'status',
        'purchaseItems',
        'itemSearch',]);
        $this->addPurchaseItem(); // Tambahkan item pembelian kosong saat reset form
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
                'created_at' => Carbon::now(),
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

    public function update($id)
    {
        $this->validate([
            'number' => 'required|string|max:255|unique:purchases,number,' . $id,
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

        DB::transaction(function() use ($id){
            $purchase = ModelPurchase::findOrFail($id);
            $purchase->update([
                'number' => $this->number,
                'supplier_id' => $this->supplier_id,
                'supplier_name' => Supplier::find($this->supplier_id)->name,
                'purchase_date' => $this->purchase_date,
                'payment_method' => $this->payment_methods,
                'status' => $this->status,
                'total' => $this->total,
                'notes' => $this->notes,
                'user_id' => Auth::user()->id,
                'updated_at' => Carbon::now(),

            ]);

            // Hapus item pembelian lama melalui model events
            foreach ($purchase->purchaseItems()->get() as $oldItem) {
                $oldItem->delete();
            }
        

            // Tambahkan item pembelian baru
            foreach($this->purchaseItems as $item){
                $purchase->purchaseItems()->create([
                    'purchase_id' => $purchase->id,
                    'raw_material_id' => $item['raw_material_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['subtotal'],
                    'updated_at' => Carbon::now(),
                ]);
            }
            Toast::success($this, 'Data pembelian berhasil diperbarui.');
            $this->closeModal();
        });
    }

    public function delete  ($id)
    {
        $purchase = ModelPurchase::findOrFail($id);
        $purchase->delete();
        Toast::success($this, 'Data pembelian berhasil dihapus.');
    }

    private function filteredPurchaseQuery(): Builder
    {
        return ModelPurchase::search($this->search)
            ->when($this->filterBy === 'today', function (Builder $query) {
                $query->whereDate('purchase_date', Carbon::today());
            })
            ->when($this->filterBy === 'this-week', function (Builder $query) {
                $query->whereBetween('purchase_date', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek(),
                ]);
            })
            
            ->when($this->filterBy === 'this-month', function (Builder $query) {
                $thisMonth = Carbon::now();
                $query->whereBetween('purchase_date', [
                    $thisMonth->copy()->startOfMonth(),
                    $thisMonth->copy()->endOfMonth(),
                ]);
            })
            ->when($this->filterBy === 'all', function (Builder $query) {
                // Tidak ada filter tambahan, ambil semua data
            })
            ->latest();
    }
}

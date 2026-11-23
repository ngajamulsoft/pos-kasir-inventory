<?php

namespace App\Livewire\Inventory;

use App\Helpers\Toast;
use App\Models\Supplier as ModelsSupplier;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class Supplier extends Component
{
    use WithPagination;
    public $search = '';
    public $name = '';
    public $phone = '';
    public $address = '';
    public $notes = '';
    public $is_active = 1;
    
    public $paginate = 10;
    public $showForm = false;
    public $supplierId = null;
    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        $suppliers = $this->suppliersQuery()->paginate($this->paginate);
        return view('livewire.inventory.supplier', compact('suppliers'));
    }

    private function suppliersQuery()
    {
        return ModelsSupplier::search($this->search)
            ->latest();
    }
    public function closeForm(){
        $this->showForm = false;
        $this->supplierId = null;
    }

    public function showModal($supplierId = null)
    {
        $this->reset(['name', 'phone', 'address', 'notes', 'is_active']);
        $this->resetValidation();

        if($supplierId !== null){
            $supplier = ModelsSupplier::findOrFail($supplierId);
            $this->supplierId = $supplier->id;
            $this->name = $supplier->name;
            $this->phone = $supplier->phone;
            $this->address = $supplier->address;
            $this->notes = $supplier->notes;
            $this->is_active = $supplier->is_active;
        }

        $this->showForm = true;
    }

    public function updatedIsActive($value)
    {
        if($this->supplierId){
            ModelsSupplier::find($this->supplierId)->update(['is_active'=>$value]);
            Toast::success($this,'Supplier status updated successfully.');
        }
    }

    public function toggleStatus(): void
    {
        $supplier = ModelsSupplier::findOrFail($this->supplierId);

        $supplier->is_active = ! (bool) $supplier->is_active;
        $supplier->save();

        // Perbarui state agar teks tombol langsung berubah.
        $this->is_active = (bool) $supplier->is_active;

        $message = $this->is_active
            ? 'Status supplier menjadi Active.'
            : 'Status supplier menjadi Not Active.';

        Toast::success($this, $message);
    }

    public function save(){
        $this->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:1000',
        ],[
            'name.required' => 'Nama supplier wajib diisi.',
        ]);

        ModelsSupplier::updateOrCreate(
            ['id'=>$this->supplierId],
            $this->only(['name','phone','address','notes','is_active'])
        );

        Toast::success($this, $this->supplierId ? 'Supplier updated successfully.' : 'Supplier created successfully.');
        $this->closeForm();
    }
    
    public function updatedSearch()
    {
        $this->resetPage(); // Reset ke halaman 1 saat search berubah
    }
}

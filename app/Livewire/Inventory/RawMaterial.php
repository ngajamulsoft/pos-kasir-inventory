<?php

namespace App\Livewire\Inventory;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\RawMaterial as ModelRawMaterial;
use App\Helpers\Toast;

#[Layout('layouts.app')]
class RawMaterial extends Component
{   
    // table
    use WithPagination;
    public $search = '';
    public $paginate = 10;
    protected $paginationTheme = 'bootstrap';

    // form
    public $name = '';
    public $code = '';
    public $unit = 'kg';
    public $stock = 0;
    public $min_stock = 0;
    public $last_purchase_price = 0;
    public $notes = '';
    public $is_active = 1;

    // modal state
    public $showModal = false;
    public $rawMaterialId = null;
    public $mode = 'create';




    public function render()
    {
        $rawMaterials = $this->rawMaterialsQuery()->paginate($this->paginate);
        $units = ModelRawMaterial::$UNIT;
        return view('livewire.inventory.raw-material',compact('rawMaterials','units'));
    }

    private function rawMaterialsQuery()
    {
        return ModelRawMaterial::search($this->search)
            ->latest();
    }

    public function updatedSearch()
    {
        $this->resetPage(); // Reset ke halaman 1 saat search berubah
    }

    public function toggleStatus(): void
    {
        $material = ModelRawMaterial::findOrFail($this->rawMaterialId);

        $material->is_active = ! (bool) $material->is_active;
        $material->save();

        // Perbarui state agar teks tombol langsung berubah.
        $this->is_active = (bool) $material->is_active;

        $message = $this->is_active
            ? 'Status raw material menjadi Active.'
            : 'Status raw material menjadi Not Active.';

        Toast::success($this, $message);
    }
    //========================== Modal Controls ==========================//
    public function openCreate()
    {
        $this->resetForm();
        $this->mode = 'create';
        $this->showModal = true;
    }

    public function openEdit($id)
    {
        $this->resetForm();
        $this->mode = 'edit';
        $this->loadRawMaterial($id);
        $this->showModal = true;

    }

    public function openDetail($id)
    {
        $this->resetForm();
        $this->mode = 'detail';
        $this->loadRawMaterial($id);
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->rawMaterialId = null;
        $this->resetValidation();
    }

    private function loadRawMaterial($id)
    {
        $material = ModelRawMaterial::findOrFail($id);
        $this->rawMaterialId = $material->id;
        $this->name = $material->name;
        $this->code = $material->code;
        $this->unit = $material->unit;
        $this->stock = $material->stock;
        $this->min_stock = $material->min_stock;
        $this->last_purchase_price = $material->last_purchase_price;
        $this->notes = $material->notes;
        $this->is_active = $material->is_active;
    }

    private function resetForm()
    {
        $this->reset(['name', 'code', 'unit', 'stock', 'min_stock', 'last_purchase_price', 'notes', 'is_active']);
        $this->resetValidation();
    }

    public function save()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'code' => ' required|string|max:50|unique:raw_materials,code,' . $this->rawMaterialId,
            'unit' => 'required|in:' . implode(',', array_keys(ModelRawMaterial::$UNIT)),
            'stock' => 'nullable|numeric|min:0',
            'min_stock' => 'nullable|numeric|min:0',
            'last_purchase_price' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:500',
            'is_active' => 'required|boolean',
        ];

        $this->validate($rules);

        ModelRawMaterial::updateOrCreate(
            ['id'=>$this->rawMaterialId],
            $this->only([
                'name',
                'code',
                'unit',
                'stock',
                'min_stock',
                'last_purchase_price',
                'notes',
                'is_active'
            ])
        );

        Toast::success($this, 'Raw Material berhasil.' . ($this->mode === 'create' ? 'ditambahkan' : 'diperbarui'));
        $this->closeModal();
    }

    public function delete($id)
    {
        $rawMaterial = ModelRawMaterial::find($id);

        if (!$rawMaterial) {
            return;
        }

        $rawMaterial->delete();

        Toast::success($this, 'Raw Material berhasil dihapus.');
    }
}

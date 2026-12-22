<?php

namespace App\Livewire\Inventory;

use App\Models\StockMovement as ModelsStockMovement;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class StockMovement extends Component
{
    use WithPagination;
    
    protected $paginationTheme = 'bootstrap';

    // data filter
    public $startDate;
    public $endDate;
    public $quickRange = 'month';

    public function mount()
    {
        $this->setQuickRange('month');
    }

    public function setQuickRange($range)
    {
        $this->quickRange = $range;
        $today = Carbon::today();
        
        if ($range === 'today') {
            $this->startDate = $today->toDateString();
            $this->endDate   = $today->toDateString();
        } elseif ($range === '7days') {
            // 6 hari ke belakang + hari ini = 7 hari
            $this->startDate = $today->copy()->subDays(6)->toDateString();
            $this->endDate   = $today->toDateString();
        } elseif ($range === 'month') {
            $this->startDate = $today->copy()->startOfMonth()->toDateString();
            $this->endDate   = $today->copy()->endOfMonth()->toDateString();
        }

        $this->resetPage(); // kembali ke halaman 1

    }

    // Otomatis dijalankan saat user mengubah tanggal awal secara manual
    public function updatedStartDate()
    {
        $this->quickRange = 'custom'; // tidak ada tombol yang aktif
        $this->resetPage();
    }

    // Otomatis dijalankan saat user mengubah tanggal akhir secara manual
    public function updatedEndDate()
    {
        $this->quickRange = 'custom';
        $this->resetPage();
    }

    // Tombol reset: kembali ke default (bulan ini)
    public function resetFilter()
    {
        $this->setQuickRange('month');
    }

    public function render()
    {
        $movements = ModelsStockMovement::with(['rawMaterial', 'user','purchase'])
            ->when($this->startDate, function ($query) {
                $query->whereDate('movement_date', '>=', $this->startDate);
            })
            ->when($this->endDate, function ($query) {
                $query->whereDate('movement_date', '<=', $this->endDate);
            })
            ->latest('movement_date')
            ->latest('id')
            ->paginate(20);

        return view('livewire.inventory.stock-movement', [
            'movements' => $movements,
        ]);
    }
}

<?php

namespace App\Livewire\Transaction;

use App\Models\Transaction;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class History extends Component
{
    use WithPagination;
    public $search = '';
    public $paginate = 10;

    public $filterBy='today';
    public $showDetail = false;
    public $selectedTransaction = null;

    protected $paginationTheme = 'bootstrap';

    public function mount()
    {
        $this->filterBy = 'today';
    }
    

    #[Layout('layouts.app')]
    public function render()
    {
        $transactions = Transaction::search($this->search)
            ->when($this->filterBy === 'today',function($query){
                $query->whereDate('transaction_date',Carbon::now());
            })
            ->when($this->filterBy === 'this-week',function($query){
                $query->whereBetween('transaction_date',[
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek()
                ]);
            })
            ->when($this->filterBy === 'last-month',function($query){
                $lastMonth = Carbon::now()->subMonth();
                $query->whereBetween('transaction_date', [
                    $lastMonth->copy()->startOfMonth(),
                    $lastMonth->copy()->endOfMonth(),
                ]);
            })
            ->when($this->filterBy === 'this-month',function($query){
                $query->whereMonth('transaction_date',Carbon::now()->month);
            })
            ->latest()
            ->paginate($this->paginate);
        return view('livewire.transaction.history',
        [
            'transactions' => $transactions
        ]);
    }

    public function showTransaction($id)
    {
        $this->selectedTransaction = Transaction::with([
            'transaction_details'
        ])->findOrFail($id);
        $this->showDetail = true;
    }

    public function closeDetail()
    {
        $this->showDetail = false;
        $this->selectedTransaction = null;
    }
}

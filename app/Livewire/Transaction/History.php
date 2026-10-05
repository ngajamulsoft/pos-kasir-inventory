<?php

namespace App\Livewire\Transaction;

use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\TransactionsExport;
use Maatwebsite\Excel\Facades\Excel;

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
        $transactions = $this->filteredTransactionsQuery()->paginate($this->paginate);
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

    public function exportPdf()
    {
        $transactions = $this->filteredTransactionsQuery()
            ->with(['user', 'transaction_details'])
            ->get();

        $pdf = Pdf::loadView('transactions.pdf',[
                'transactions' => $transactions
        ]);
        
        return response()->streamDownload(
                fn() => print($pdf->output()),
                'transactions.pdf'
        );



    }

    private function filteredTransactionsQuery(): Builder
    {
        return Transaction::search($this->search)
            ->when($this->filterBy === 'today', function (Builder $query) {
                $query->whereDate('transaction_date', Carbon::today());
            })
            ->when($this->filterBy === 'this-week', function (Builder $query) {
                $query->whereBetween('transaction_date', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek(),
                ]);
            })
            ->when($this->filterBy === 'last-month', function (Builder $query) {
                $lastMonth = Carbon::now()->subMonth();
                $query->whereBetween('transaction_date', [
                    $lastMonth->copy()->startOfMonth(),
                    $lastMonth->copy()->endOfMonth(),
                ]);
            })
            ->when($this->filterBy === 'this-month', function (Builder $query) {
                $thisMonth = Carbon::now();
                $query->whereBetween('transaction_date', [
                    $thisMonth->copy()->startOfMonth(),
                    $thisMonth->copy()->endOfMonth(),
                ]);
            })
            ->latest();
    }

    public function exportExcel()
    {
        return Excel::download(
            new TransactionsExport($this->filterBy),
            'transactions.xlsx'
        );
    }
}

<?php

namespace App\Exports;

use App\Models\Transaction;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TransactionsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $filterBy;

    public function __construct($filterBy)
    {
        $this->filterBy = $filterBy;
    }
    public function collection(): EloquentCollection
    {
        $query = Transaction::query();

        switch($this->filterBy){
            case 'today':
                $query->whereDate('transaction_date',today());
                break;
            case 'this-week':
                $query->whereBetween('transaction_date',[
                    now()->startOfWeek(),
                    now()->endOfWeek()
                ]);
                break;
            case 'last-month':
                $query->whereBetween('transaction_date',[
                    now()->subMonth()->startOfMonth(),
                    now()->subMonth()->endOfMonth()
                ]);
                break;
            case 'this-month':
                $query->whereBetween('transaction_date',[
                    now()->startOfMonth(),
                    now()->endOfMonth()
                ]);

        }

        return $query
            ->with(['user', 'transaction_details'])
            ->get();
    }

    public function headings():array
    {
        return [
            'DATE',
            'CASHIER',
            'ITEMS',
            'PAYMENT METHOD',
            'INVOICE',
            'TOTAL'
        ];
    }

    public function map($transaction): array
    {
        return [
            $transaction->transaction_date->format('Y-m-d'),
            $transaction->user->name,
            $transaction->transaction_details->count(),
            $transaction->payment_method,
            $transaction->invoice,
            $transaction->total
        ];
    }
}

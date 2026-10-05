@section('title', 'Riwayat Transaksi')
<div>
    <div class="row mb-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="page-heading">Transaction History</h2>
            <div class="d-flex gap-2">
                <button 
                    type="button"
                    wire:click="exportExcel"
                    class="btn btn-outline-success btn-sm"
                    >
                    Export to Excel
                </button>
                <button 
                    type="button" 
                    wire:click="exportPdf"
                    class="btn btn-outline-danger btn-sm"
                    >
                    Export to PDF
                </button>

            </div>

        </div>
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <select wire:model.live="filterBy" class="form-select" aria-label="Default select example">
                            <option value="">Select Filter</option>
                            <option value="today" >Today</option>
                            <option value="this-week">This Week</option>
                            <option value="last-month">Last Month</option>
                            <option value="this-month">This Month</option>
                        </select>
                        
                    </div>
                    <div class="d-flex align-items-center">
                        <input wire:model.live.debounce.300ms="search" type="text" class="form-control " placeholder="Cari ID Transaksi">
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th scope="col">Date</th>
                                <th scope="col">Cashier</th>
                                <th scope="col">Items</th>
                                <th scope="col">Payment Method</th>
                                <th scope="col">ID Transaksi</th>
                                <th scope="col">Total</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $transaction)
                                <tr>
                                    <td>{{ $transaction->transaction_date->translatedFormat('l, j F Y') }}

                                    </td>
                                    <td>{{ $transaction->user->name }}</td>
                                    <td>{{ count($transaction->transaction_details) }}</td>
                                    <td>
                                        <span class="badge bg-success">{{ $transaction->payment_method }}</span>
                                    </td>
                                    <td>{{ $transaction->invoice }}</td>
                                    <td>Rp.{{ number_format($transaction->total,0,',','.') }}</td>
                                    <td>
                                        <button wire:click="showTransaction({{ $transaction->id }})" class="btn btn-primary btn-sm">View</button>
                                    </td>
                                   
                                </tr>
                            @empty
                                <tr>

                                    <td colspan="7" class="text-center">
                                        No transactions found.

                                    </td>
                                </tr>
                                
                            @endforelse   
                        </tbody>

                    </table>
                </div>
                {{ $transactions->links() }}
            </div>

        </div>
    </div>
    <!-- Modal -->
    @if($showDetail && $selectedTransaction)
    
        <div class="modal fade show d-block" tabindex="-1">

            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Detail Transaksi</h5>
                        <button type="button" class="btn-close" wire:click="closeDetail"></button>
                    </div>
                    <div class="modal-body">
                        <h5 class="text-bold">{{ $selectedTransaction->invoice }}</h5>
                        <p class="text-muted">{{ $selectedTransaction->transaction_date->translatedFormat('l, j F Y') }}</p>

                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th scope="col">Product</th>
                                        <th scope="col">Variant</th>
                                        <th scope="col">Quantity</th>
                                        <th scope="col">Price</th>
                                        <th scope="col">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($selectedTransaction->transaction_details as $detail)
                                        <tr>
                                            <td>{{ $detail->product_name }}</td>
                                            <td>{{ $detail->variant_name }}</td>
                                            <td>{{ $detail->qty }}</td>
                                            <td>Rp.{{ number_format($detail->harga_jual,0,',','.') }}</td>
                                            <td>Rp.{{ number_format(($detail->harga_jual * $detail->qty),0,',','.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" wire:click="closeDetail">Close</button>
                    </div>
                </div>
            </div>

        </div>
    @endif

</div>

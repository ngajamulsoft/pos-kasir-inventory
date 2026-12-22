@section('title', 'Purchases')
<div>
    <div class="d-flex justify-content-end align-items-center mb-3">
        <button wire:click="openCreate" type="button" class="btn btn-primary">
            <i class="fa fa-plus me-1"></i>
            Tambah Purchase
        </button>
    </div>
    <div class="card mb-3">
        <div class="card-body">
            {{-- judul dan search input --}}
            <div class="d-flex flex-column flex-md-row align-items-center justify-content-between mb-3">

                <div class="d-flex w-100 w-md-auto">
                    <h5 class="card-title">Purchase List</h5>
                </div>
                
                <div class="d-flex w-100 w-md-50 mb-3">

                    <input wire:model.live.debounce.300ms="search" type="text" class="form-control" placeholder="Cari Nama Supplier , Tanggal atau Nomor Pembelian">
                    
                </div>
            </div>
            {{-- menammbahkan filter today, this week, this month --}}

            <div class="d-flex flex-column flex-md-row justify-content-end mb-3">
                <select wire:model.live="filterBy" class="form-select w-auto" aria-label="Default select example">
                    <option value="">Select Filter</option>
                    <option value="today" >Today</option>
                    <option value="this-week">This Week</option>
                    <option value="this-month">This Month</option>
                    <option value="all">All</option>
                </select>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-responsive-sm">
                    <thead>
                        <tr>
                            <th>Nomor PO</th>
                            <th>Tanggal</th>
                            <th>Supplier</th>
                            <th>Payment Method</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($purchases as $purchase) 
                        <tr>
                            <td>{{ strtoupper($purchase->number) }}</td>
                            <td>
                                {{ $purchase->purchase_date }}
                            </td>
                            <td>{{ $purchase->supplier_name }}</td>
                            <td>{{ strtoupper($purchase->payment_method) }}</td>
                            <td>Rp.{{ number_format($purchase->total, 0, ',', '.') }}</td>
                            <td>
                                @if ($purchase->status === 'paid')
                                    <span class="badge bg-success">Paid</span>
                                @elseif ($purchase->status === 'unpaid')
                                    <span class="badge bg-danger">Unpaid</span>
                                
                                @elseif ($purchase->status === 'partial')
                                    <span class="badge bg-warning">Partial</span>
                                @else
                                    <span class="badge bg-danger">Canceled</span>
                                @endif
                            </td>
                            <td class="text-center">
                                    <div class="d-flex justify-content-center align-items-center gap-2">

                                        <button wire:click="openDetail({{ $purchase->id }})"
                                            class="btn btn-info" title="Detail">
                                            <i class="fa fa-eye fa-fw"></i>
                                        </button>
                                        <button wire:click="openEdit({{ $purchase->id }})"
                                            class="btn btn-primary" title="Edit">
                                            <i class="fa fa-edit fa-fw"></i>
                                        </button>
                                        <x-delete-button
                                            action="delete"
                                            :id="$purchase->id" 
                                        />
                                    </div>
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                <span class="text-primary">Purchase tidak ditemukan</span>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $purchases->links() }}
        </div>
    </div>

    <!-- Modal -->
    @if($showModal)
        <div class="modal-backdrop fade show" wire:click="closeModal">
        </div>
    
        <div class="modal fade show d-block" tabindex="-1" wire:keydown.escape.window="closeModal">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    {{-- Header --}}
                    <div class="modal-header">
                        <h5 class="modal-title">
                            @if($mode === 'detail')
                                <i class="fa fa-eye me-2"></i> Detail Purchase
                            @elseif($mode === 'edit')
                                <i class="fa fa-edit me-2"></i> Edit Purchase
                            @else
                                <i class="fa fa-plus me-2"></i> Tambah Purchase
                            @endif
                        </h5>
                        <button type="button" class="btn-close" wire:click="closeModal"></button>
                    </div>

                    {{-- Body --}}
                    <div class="modal-body">
                        @if($mode === 'detail')
                            {{-- DETAIL MODE (READ-ONLY) --}}
                            <dl class="row gy-2 mb-3">
                                <dt class="col-sm-3">PO Number :</dt>
                                <dd class="col-sm-9">{{ strtoupper($number) }}</dd>

                                <dt class="col-sm-3">Nama Supplier :</dt>
                                <dd class="col-sm-9">{{ strtoupper($supplier_name) }}</dd>

                                <dt class="col-sm-3">Tanggal : </dt>
                                <dd class="col-sm-9">
                                    {{ $purchase_date ? \Carbon\Carbon::parse($purchase_date)->format('d M Y') : '-' }}
                                </dd>
                                
                                <dt class="col-sm-3">Payment Method :</dt>
                                <dd class="col-sm-9">
                                    <span class="badge bg-info">{{ $payment_methods }}</span>
                                </dd>

                                <dt class="col-sm-3">Status : </dt>
                                <dd class="col-sm-9">
                                    @if ($status === 'paid')
                                        <span class="badge bg-success">Paid</span>
                                    @elseif ($status === 'unpaid')
                                        <span class="badge bg-danger">Unpaid</span>
                                    @elseif ($status === 'canceled')
                                        <span class="badge bg-danger">Canceled</span>
                                    @elseif ($status === 'partial')
                                        <span class="badge bg-warning">Partial</span>
                                    @endif
                                </dd>

                                <dt class="col-sm-3">Total : </dt>
                                <dd class="col-sm-9">Rp {{ number_format($total, 0, ',', '.') }}</dd>
                            
                                <dt class="col-sm-3">Catatan</dt>
                                <dd class="col-sm-9">
                                    @if ($notes)
                                        {{ $notes }}
                                    @else
                                        <span> - </span>
                                    @endif
                                </dd>
                            </dl>
                            
                            <div class="row">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-responsive-sm">
                                            <thead>
                                                <tr>
                                                    <th>Bahan</th>
                                                    <th>Quantity</th>
                                                    <th>Unit Price</th>
                                                    <th>Subtotal</th>
                                                    
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($purchaseItems as $item)
                                                <tr>
                                                    <td>
                                                        
                                                        {{ $item['raw_material_name'] }}
                                                    </td>
                                                    <td>
                                                        {{ $item['quantity'] }}

                                                    </td>
                                                    <td>
                                                        
                                                        Rp {{ number_format($item['unit_price'], 0, ',', '.') }}
                                                    </td>
                                                    <td>
                                                        Rp {{ number_format($item['subtotal'], 0, ',', '.') }}

                                                    </td>

                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                        @else
                            {{-- CREATE / EDIT MODE (FORM) --}}
                            <form id="purchase-form"
                            @if($mode === 'create')
                                wire:submit.prevent="store"
                            @elseif($mode === 'edit')
                                wire:submit.prevent="update({{ $purchaseId }})"
                            @endif
                            
                            >
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="number" class="form-label">PO Number <span class="text-danger">*</span></label>
                                        <input type="text" wire:model="number" class="form-control" 
                                        readonly >
                                    
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <div class="form-group" wire:ignore>

                                            <label for="purchase_date" class="form-label">Tanggal Pembelian <span class="text-danger">*</span></label>

                                            <div class="input-group">

                                            <input 
                                                id="purchase_date"
                                                type="date" wire:model="purchase_date" class="form-control @error('purchase_date') is-invalid 
                                                @enderror" id="purchase_date" @if ($mode === 'detail') disabled @endif>
                                            @error('purchase_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="name" class="form-label">Nama Supplier <span class="text-danger">*</span></label>
                                        <select wire:model="supplier_id" class="form-select @error('supplier_id') is-invalid @enderror" id="supplier_id" @if($mode === 'detail') disabled @endif>
                                            <option value="">-- Pilih Supplier --</option>
                                            @foreach($suppliers as $supplier )
                                                <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    
                                    <div class="col-md-4 mb-3">
                                        <label for="stock" class="form-label">Payment Method</label>
                                        <select wire:model="payment_methods" class="form-select @error('payment_methods') is-invalid @enderror" id="payment_methods" @if($mode === 'detail') disabled @endif>
                                            @foreach($paymentMethods as $key => $label)
                                                <option value="{{ $key }}">{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        @error('payment_methods') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="status" class="form-label">Status</label>
                                        <select wire:model="status" class="form-select @error('status') is-invalid @enderror" id="status" @if($mode === 'detail') disabled @endif>
                                            @foreach($statuses as $key => $label)
                                                <option value="{{ $key }}">{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <label for="total" class="form-label">Total</label>
                                        <input type="text"  class="form-control @error('total') is-invalid @enderror" id="total" rows="3" placeholder="Total" @if($mode === 'detail') readonly @endif
                                        readonly
                                        value="{{ number_format((float)($this->total ?? 0), 0, ',', '.') }}"
                                        >
                                        @error('total') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>


                                <div class="row mb-3">
                                    <label for="notes" class="form-label">Catatan</label>
                                    <textarea wire:model="notes" class="form-control @error('notes') is-invalid @enderror" id="notes" rows="3" placeholder="Catatan tambahan..." @if($mode === 'detail') readonly @endif></textarea>
                                    @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="row">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-responsive-sm">
                                            <thead>
                                                <tr>
                                                    <th>Bahan</th>
                                                    <th>Quantity</th>
                                                    <th>Unit Price</th>
                                                    <th>Subtotal</th>
                                                    <th>
                                                        <button
                                                            type="button"
                                                            class="btn btn-success d-flex align-items-center" wire:click="addPurchaseItem"
                                                        >
                                                            <i class="fa fa-plus"></i>

                                                        </button>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($purchaseItems as $index => $item)

                                                <tr wire:key="item-{{ $index }}">
                                                    <td>
                                                        <input type="text" 
                                                            wire:model.live.debounce.300ms="itemSearch.{{ $index }}" 
                                                            list="material-options" 
                                                            class="form-control" 
                                                            placeholder="Ketik nama material...">
                                                            
                                                        <datalist id="material-options">
                                                            @foreach($rawMaterials as $m)
                                                                <option value="{{ $m->name }}" data-id="{{ $m->id }}" data-unit="{{ $m->unit }}">{{ $m->name }}</option>
                                                            @endforeach
                                                        </datalist>

                                                        <!-- Hidden input untuk ID -->
                                                        <input type="hidden" wire:model="purchaseItems.{{ $index }}.raw_material_id">
                                                    </td>
                                                    <td>
                                                        <div class="input-group">

                                                            <input type="number"
                                                            step="any" min="0"
                                                            wire:model.live="purchaseItems.{{ $index }}.quantity" 
                                                            class="form-control @error('purchaseItems.'.$index.'.quantity') 
                                                            is-invalid @enderror" placeholder="Quantity">
                                                            <span class="input-group-text">{{ $purchaseItems[$index]['unit'] ?? '-' }}</span>
                                                            @error('purchaseItems.'.$index.'.quantity')
                                                                <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                                            @enderror
                                                        </div>

                                                    </td>
                                                    <td>


                                                        
                                                        <input type="number" 
                                                        wire:model.blur="purchaseItems.{{ $index }}.unit_price" 
                                                        class="form-control @error('purchaseItems.'.$index.'.unit_price') 
                                                        is-invalid @enderror" placeholder="0" 
                                                        >
                                                        @error('purchaseItems.'.$index.'.unit_price')
                                                            <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                                        @enderror

                                                    </td>
                                                    <td>
                                                        <input type="text" 
                                                            class="form-control bg-light" 
                                                            readonly
                                                            value="{{ number_format((float)($purchaseItems[$index]['subtotal'] ?? 0), 0, ',', '.') }}">

                                                    </td>

                                                    <td>
                                                        @if(count($purchaseItems) > 1)
                                                            <button wire:click="removePurchaseItem({{ $index }})" type="button" class="btn btn-danger"><i class="fa fa-trash"></i></button>
                                                        @else
                                                            <button wire:click="removePurchaseItem({{ $index }})" type="button" class="btn btn-danger" disabled><i class="fa fa-trash" ></i></button>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </form>
                        @endif
                    </div>

                    {{-- Footer --}}
                    <div class="modal-footer">
                        @if($mode === 'detail')
                            <button type="button" class="btn btn-secondary" wire:click="closeModal">Tutup</button>
                            <button type="button" class="btn btn-primary" wire:click="openEdit({{ $purchaseId }})">
                                <i class="fa fa-edit me-1"></i> Edit
                            </button>
                        @else
                            <button type="button" class="btn btn-secondary" wire:click="closeModal">Batal</button>
                            <button type="submit" form="purchase-form" class="btn btn-primary">
                                @if($mode === 'create')
                                    <i class="fa fa-save me-1"></i> Simpan
                                @else
                                    <i class="fa fa-save me-1"></i> Update
                                @endif
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif



    
</div>

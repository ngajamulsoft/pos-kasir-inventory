@section('title', 'Raw Material')
<div>
    <div class="d-flex justify-content-end align-items-center mb-3">
        <button wire:click="openCreate" type="button" class="btn btn-primary">
            <i class="fa fa-plus me-1"></i>
            Tambah Raw Material
        </button>
    </div>
    <div class="card mb-3">
        <div class="card-body">
            <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 mb-3">

                <div class="d-flex w-100 w-md-auto">
                    <h5 class="card-title">Raw Material List</h5>
                </div>
                
                <div class="d-flex w-100 w-md-50 mb-3">

                    <input wire:model.live.debounce.300ms="search" type="text" class="form-control" placeholder="Cari Nama atau Kode Raw Material">
                    
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-responsive-sm">
                    <thead>
                        <tr>
                            <th>name</th>
                            <th>Unit</th>
                            <th>Stock</th>
                            <th>Min Stock</th>
                            <th>Last Purchase</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rawMaterials as $rawmaterial) 
                        <tr>
                            <td>{{ strtoupper($rawmaterial->name) }}</td>
                            <td>
                                <span class="badge badge-info">{{ $units[$rawmaterial->unit] ?? $rawmaterial->unit }}</span>
                            </td>
                            <td>{{ number_format($rawmaterial->stock) }} {{ $rawmaterial->unit }}</td>
                            <td>{{ number_format($rawmaterial->min_stock) }} {{ $rawmaterial->unit }}</td>
                            <td>Rp.{{ number_format($rawmaterial->last_purchase_price, 0, ',', '.') }}</td>
                            <td>{!! $rawmaterial->is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>' !!}</td>
                            <td class="text-center">
                                    <div class="d-flex justify-content-center align-items-center gap-2">

                                        <button wire:click="openDetail({{ $rawmaterial->id }})"
                                            class="btn btn-info" title="Detail">
                                            <i class="fa fa-eye fa-fw"></i>
                                        </button>
                                        <button wire:click="openEdit({{ $rawmaterial->id }})"
                                            class="btn btn-primary" title="Edit">
                                            <i class="fa fa-edit fa-fw"></i>
                                        </button>
                                        <x-delete-button
                                            action="delete"
                                            :id="$rawmaterial->id" 
                                        />
                                    </div>
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Raw Material tidak ditemukan
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $rawMaterials->links() }}
        </div>
    </div>

    <!-- Modal -->
    @if($showModal)
    <div class="modal-backdrop fade show" wire:click="closeModal" wire:keydown.escape="closeModal">
    </div>
    
    <div class="modal fade show d-block" tabindex="-1" wire:click.stop>
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                {{-- Header --}}
                <div class="modal-header">
                    <h5 class="modal-title">
                        @if($mode === 'detail')
                            <i class="fa fa-eye me-2"></i> Detail Raw Material
                        @elseif($mode === 'edit')
                            <i class="fa fa-edit me-2"></i> Edit Raw Material
                        @else
                            <i class="fa fa-plus me-2"></i> Tambah Raw Material
                        @endif
                    </h5>
                    <button type="button" class="btn-close" wire:click="closeModal"></button>
                </div>

                {{-- Body --}}
                <div class="modal-body">
                    @if($mode === 'detail')
                        {{-- DETAIL MODE (READ-ONLY) --}}
                        <dl class="row gy-2 mb-3">
                            <dt class="col-sm-3">Kode</dt>
                            <dd class="col-sm-9">{{ strtoupper($code) }}</dd>

                            <dt class="col-sm-3">Nama</dt>
                            <dd class="col-sm-9">{{ strtoupper($name) }}</dd>

                            <dt class="col-sm-3">Unit</dt>
                            <dd class="col-sm-9">
                                <span class="badge bg-info">{{ $units[$unit] ?? $unit }}</span>
                            </dd>

                            <dt class="col-sm-3">Stok Saat Ini</dt>
                            <dd class="col-sm-9">{{ number_format($stock) }} {{ $unit }}</dd>

                            <dt class="col-sm-3">Minimum Stok</dt>
                            <dd class="col-sm-9">{{ number_format($min_stock) }} {{ $unit }}</dd>

                            <dt class="col-sm-3">Harga Beli Terakhir</dt>
                            <dd class="col-sm-9">Rp {{ number_format($last_purchase_price, 0, ',', '.') }}</dd>

                            <dt class="col-sm-3">Status</dt>
                            <dd class="col-sm-9">
                                @if($rawMaterialId)
                                        <button
                                            type="button"
                                            wire:click="toggleStatus"
                                            class="btn {{ $is_active ? 'btn-success' : 'btn-secondary' }}"
                                        >
                                            {{ $is_active ? 'Active' : 'Not Active' }}
                                        </button>
                                        
                                @endif
                            </dd>

                            <dt class="col-sm-3">Catatan</dt>
                            <dd class="col-sm-9">
                                @if ($notes)
                                    {{ $notes }}
                                @else
                                    <span> - </span>
                                @endif
                            </dd>
                        </dl>
                    @else
                        {{-- CREATE / EDIT MODE (FORM) --}}
                        <form wire:submit.prevent="save">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="code" class="form-label">Kode <span class="text-danger">*</span></label>
                                    <input type="text" wire:model="code" class="form-control @error('code') is-invalid @enderror" id="code" placeholder="Contoh: RM-001" @if($mode === 'detail') readonly @endif>
                                    @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
                                    <input type="text" wire:model="name" class="form-control @error('name') is-invalid @enderror" id="name" placeholder="Nama Raw Material" @if($mode === 'detail') readonly @endif>
                                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="unit" class="form-label">Unit <span class="text-danger">*</span></label>
                                    <select wire:model="unit" class="form-select @error('unit') is-invalid @enderror" id="unit" @if($mode === 'detail') disabled @endif>
                                        @foreach($units as $key => $label)
                                            <option value="{{ $key }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('unit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="stock" class="form-label">Stok Awal</label>
                                    <input type="number" wire:model="stock" class="form-control @error('stock') is-invalid @enderror" id="stock" min="0" step="0.01" @if($mode === 'detail') readonly @endif>
                                    @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="min_stock" class="form-label">Minimum Stok</label>
                                    <input type="number" wire:model="min_stock" class="form-control @error('min_stock') is-invalid @enderror" id="min_stock" min="0" step="0.01" @if($mode === 'detail') readonly @endif>
                                    @error('min_stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="last_purchase_price" class="form-label">Harga Beli Terakhir</label>
                                    <input type="number" wire:model="last_purchase_price" class="form-control @error('last_purchase_price') is-invalid @enderror" id="last_purchase_price" min="0" step="100" @if($mode === 'detail') readonly @endif>
                                    @error('last_purchase_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Status : </label>

                                    @if($rawMaterialId)
                                        <button
                                            type="button"
                                            wire:click="toggleStatus"
                                            class="btn {{ $is_active ? 'btn-success' : 'btn-secondary' }}"
                                        >
                                            {{ $is_active ? 'Active' : 'Not Active' }}
                                        </button>
                                        
                                    @endif
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="notes" class="form-label">Catatan</label>
                                <textarea wire:model="notes" class="form-control @error('notes') is-invalid @enderror" id="notes" rows="3" placeholder="Catatan tambahan..." @if($mode === 'detail') readonly @endif></textarea>
                                @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </form>
                    @endif
                </div>

                {{-- Footer --}}
                <div class="modal-footer">
                    @if($mode === 'detail')
                        <button type="button" class="btn btn-secondary" wire:click="closeModal">Tutup</button>
                        <button type="button" class="btn btn-primary" wire:click="openEdit({{ $rawMaterialId }})">
                            <i class="fa fa-edit me-1"></i> Edit
                        </button>
                    @else
                        <button type="button" class="btn btn-secondary" wire:click="closeModal">Batal</button>
                        <button type="submit" wire:click="save" class="btn btn-primary">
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

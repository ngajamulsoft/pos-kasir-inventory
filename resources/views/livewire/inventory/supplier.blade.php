@section('title', 'Supplier')
<div>
    <div class="d-flex justify-content-end align-items-center mb-3">
        <button wire:click="showModal()" type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSupplierModal">
            Tambah Supplier
        </button>
    </div>
    <div class="card mb-3">
        <div class="card-body">
            <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 mb-3">

                <div class="d-flex w-100 w-md-auto">
                    <h5 class="card-title">Supplier List</h5>
                </div>
                
                <div class="d-flex w-100 w-md-50 mb-3">

                    <input wire:model.live.debounce.300ms="search" type="text" class="form-control" placeholder="Cari Supplier">
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-responsive-sm">
                    <thead>
                        <tr>
                            <th>name</th>
                            <th>phone</th>
                            <th>address</th>
                            <th>notes</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($suppliers as $supplier) 
                        <tr>
                            <td>{{ $supplier->name }}</td>
                            <td>{{ $supplier->phone }}</td>
                            <td>{{ $supplier->address }}</td>
                            <td>{{ $supplier->notes }}</td>
                            <td>{!! $supplier->is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>' !!}</td>
                            <td>
                                <button wire:click="showModal({{ $supplier->id }})" class="btn btn-sm btn-primary">Edit</button>
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                Supplier tidak ditemukan
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $suppliers->links() }}
        </div>
    </div>

    <!-- Modal -->
    @if($showForm)
        <div class="modal fade show d-block" tabindex="-1">
            <div class="modal-dialog modal-md modal-dialog-scrollable">
                <form wire:submit.prevent="save">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            {{ $supplierId ? 'Edit Supplier' : 'Tambah Supplier' }}
                        </h5>
                        <button type="button" class="btn-close" wire:click="closeForm"></button>
                    </div>
                    <div class="modal-body">

                        <div class="form-group mb-3">
                            <label for="name" class="form-label">Nama Supplier</label>
                            <input type="text" wire:model="name" class="form-control @error('name') is-invalid @enderror" id="name">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror

                        </div>
                        <div class="form-group mb-3">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="text" wire:model="phone" class="form-control @error('phone') is-invalid @enderror" id="phone">
                            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="address" class="form-label">Alamat</label>
                            <input type="text" wire:model="address" class="form-control @error('address') is-invalid @enderror" id="address">
                            @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="notes" class="form-label">Catatan</label>
                            <textarea wire:model="notes" class="form-control @error('notes') is-invalid @enderror" id="notes"></textarea>
                            @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        @if($supplierId)
                            <button
                                type="button"
                                wire:click="toggleStatus"
                                class="btn {{ $is_active ? 'btn-success' : 'btn-secondary' }}"
                            >
                                {{ $is_active ? 'Active' : 'Not Active' }}
                            </button>
                            
                        @endif
                        
                    </div>
                    <div class="modal-footer">
                       
                        <button type="submit" class="btn btn-primary">{{ $supplierId ? 'Update' : 'Save' }}</button>
                        
                        <button type="button" class="btn btn-danger" wire:click="closeForm">Close</button>
                    </div>
                </div>
                </form>
            </div>
        </div>
    @endif
</div>

<div>
    <div class="row page-titles mx-0">
        <div class="col-sm-6 p-md-0">
            <div class="breadcrumb-range-picker">
                <span><i class="fa fa-calendar"></i></span>
                <span class="ml-1">{{ now()->format('d-m-Y') }}</span>
            </div>
        </div>
        <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Products</a></li>
                <li class="breadcrumb-item active" aria-current="page">List</li>
            </ol>
        </div>
    </div>
    <div class="container-fluid">
        <input wire:model.live.debounce.300ms="search" id="search" type="text" class="form-control mb-3" name="search" placeholder="Search...">
        <div class="row justify-content-between mb-3">
            <div class="col-12 d-flex flex-column flex-md-row align-items-center justify-content-between">
                <h2 class="page-heading">Product Management</h2>
                <button wire:click="createProduct" class="btn btn-primary">Add Product</button>
            </div>
        </div>
        @if(session('message'))
            <div class="alert alert-{{ session('type') }} alert-dismissible fade show">
                <button type="button" class="close h-100" data-dismiss="alert" aria-label="Close"><span class="mdi mdi-close"></span>
                </button>
                {{ session('message') }}
            </div>
        @endif
        
        <div class="row">

            @if($formVisible)
                @if($formUpdate)
                    <livewire:product.edit 
                        :productId="$editProductId"
                        :key="$editProductId"
                    />
                @else
                    <livewire:product.create />
                @endif
            @endif
        </div>

        <div class="row">
            <div class="col-xl-12">
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex align-items-center">

                            <div class="col">
                                <h5 class="card-title">Products</h5>
                            </div>
                            <div class="col">
                                
                                    
                                        <div class="d-flex align-items-center justify-end mb-3">
                                            <label for="perPage" class="me-2 fw-medium text-secondary">
                                                Per Page
                                            </label>

                                            <select
                                                wire:model.live = 'perPage'
                                                 id="perPage" class="form-select form-select-sm" style="width: 80px;">
                                                <option value="5">5</option>
                                                <option value="10">10</option>
                                                <option value="20">20</option>
                                                <option value="50">50</option>
                                                <option value="100">100</option>
                                            </select>
                                        </div>
                                    
                                
                            </div>
                            
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-responsive-sm">
                                <thead>
                                    <tr>
                                        <th scope="col" >
                                            Category
                                            <button wire:click="setSortBy('category_id')" class="text-success ms-2">
                                                <i  class="fa fa-sort"></i>
                                            </button>
                                        </th>
                                        <th scope="col" >
                                            Name
                                            <button wire:click="setSortBy('name')" class="text-success ms-2">
                                                <i  class="fa fa-sort"></i>
                                            </button>
                                        </th>
                                        <th scope="col">
                                            Aktif
                                            <button wire:click="setSortBy('is_active')" class="text-success ms-2">
                                                <i  class="fa fa-sort"></i>
                                            </button>
                                        </th>
                                        <th scope="col">
                                            Favorite
                                            <button wire:click="setSortBy('is_favorite')" class="text-success ms-2">
                                                <i  class="fa fa-sort"></i>
                                            </button>
                                        </th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($products as $product)
                                    <tr>
                                        <td>{{ $product->category?->name }}</td>
                                        <td>{{ $product->name }}</td>
                                        <td>
                                            
                                            
                                            <div class="d-flex align-items-center gap-2 justify-content-center">
                                                {{-- Badge Status --}}
                                                @if($product->is_active)
                                                    <span class="badge bg-success">Active</span>
                                                @else
                                                    <span class="badge bg-danger">Inactive</span>
                                                @endif
                                                {{-- Tombol Toggle --}}
                                                <button 
                                                wire:click="toggleActivate({{ $product->id }})" 
                                                class="badge border-0 {{ $product->is_active ? 'bg-warning' : 'bg-success' }}"
                                                title="{{ $product->is_active ? 'Nonaktifkan' : 'Aktifkan' }}"
                                                >
                                                <i class="fa fa-solid fa-toggle-on mr-0"></i>
                                            </button>
                                        </div>
                                        
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2 justify-content-center">
                                                {{-- Badge Status --}}
                                                @if($product->is_favorite)
                                                    <span class="badge bg-success">Active</span>
                                                @else
                                                    <span class="badge bg-danger">Inactive</span>
                                                @endif

                                                {{-- Tombol Toggle --}}
                                                <button 
                                                    wire:click="toggleFavorite({{ $product->id }})" 
                                                    class="badge border-0 {{ $product->is_favorite ? 'bg-warning' : 'bg-success' }}"
                                                    title="{{ $product->is_favorite ? 'Nonaktifkan' : 'Aktifkan' }}"
                                                >
                                                    <i class="fa fa-solid fa-toggle-on mr-0"></i>
                                                </button>
                                            </div>
                                        
                                        </td>
                                        <td style="width: 150px">
                                            <div class="d-flex align-items-center gap-2 flex-nowrap">
                                            <button 
                                                wire:click="showDetail({{ $product->id }})" 
                                                type="button" 
                                                class="btn btn-info btn-sm" 
                                                
                                                >Detail</button>


                                            <button wire:click="editProduct({{ $product->id }})" class="btn btn-success btn-sm  ">Edit</button>
                                            <x-delete-button
                                            action="deleteProduct"
                                            :id="$product->id" />
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-danger">No Data</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                                {{ $products->links() }}

                    </div>
                </div>
            </div>
        </div>

</div>
<!-- Modal -->

<div class="modal fade" id="modalDetail">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Product</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                @if($selectedProduct)
                
                <img src="{{ $selectedProduct->image ? asset($selectedProduct->image) : 'https://placehold.co/200x200' }}" class="img-fluid img-thumbnail rounded mb-3" alt="">
                    
                <h4 class="fw-bold">Nama Produk : {{ $selectedProduct->name}}</h4>
                <p class="text-primary">Kategori : {{ $selectedProduct->category?->name }}</p>
                    
                
                <div class="table-responsive">
                    <table class="table table-striped table-responsive-sm">
                        <thead>
                            <tr>
                                
                                <th>Varian</th>
                                <th>Harga Modal</th>
                                <th>Harga Jual</th>
            
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($selectedProduct->product_details as $detail)
                            <tr>
                                <td>{{ $detail->variant->name }}</td>
                                <td class="color-primary fw-bold">{{ number_format($detail->harga_modal) }}
                                </td>
                                <td class="color-primary fw-bold">{{ number_format($detail->harga_jual) }}
                                </td>
                                
                            </tr>
                            
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                
            </div>
        </div>
    </div>
</div>
{{-- End Modal --}}

<script>
document.addEventListener('livewire:init', () => {
    Livewire.on('show-detail-modal', () => {
        $('#modalDetail').modal('show');
    });
});
</script>
</div>

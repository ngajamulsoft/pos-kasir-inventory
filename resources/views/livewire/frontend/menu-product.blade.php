<div>
    <div class="row d-flex align-items-center">
        <div class="col-12 col-md-6">
            <h1 class="title-2" style="color: #004122;">Menu</h1>
        </div>
        <div class="col-12 col-md-6">
            <form class="d-flex" role="search">
                <input wire:model.live.debounce.500ms="search" class="form-control rounded-0" type="search" placeholder="Search Product"
                    aria-label="Search">
                <button
                    class="btn btn-outline-success d-flex align-items-center justify-content-center rounded-0"
                    type="submit">
                    <iconify-icon icon="mdi:magnify"></iconify-icon>
                </button>
            </form>
        </div>
    </div>
    <div class="categories mt-4">
        <div class="d-md-none">
            <div class="dropdown">
                <button class="btn btn-outline-success dropdown-toggle w-100" type="button"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    Pilih Kategori
                </button>
                <ul class="dropdown-menu w-100">
                    <li>
                        <button wire:click="filterCategory('all')" class="dropdown-item" >All Menu</button>
                    </li>
                    @foreach($categories as $category)
                    <li>
                        <button wire:click="filterCategory('{{ $category->name }}')" class="dropdown-item" >{{ $category->name }}</button>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <ul class="d-none d-md-flex align-items-center justify-content-center gap-2 flex-wrap mt-0 mt-md-3">
            <li>

                <button wire:click="filterCategory('all')" class="btn  {{ $selectedCategory == 'all' ? 'btn-success' : 'btn-outline-success' }} rounded-5">All Menu</button>
            </li>
            @foreach($categories as $category)
            <li>
                <button wire:click="filterCategory('{{ $category->name }}')" class="btn  {{ $selectedCategory == $category->name ? 'btn-success' : 'btn-outline-success' }} rounded-5">{{ $category->name }}</button>
            </li>
            @endforeach
        </ul>
    </div>
    <div class="row mt-4 g-4">
        @forelse($products as $product)
        <div class="col-12 col-md-4 col-lg-2">
            <div class="card h-100">
                <div class="card-body">
                    <img src="{{ $product->image ? asset($product->image) : 'https://placehold.co/200x200' }}" alt="dummy" class="img-fluid w-100">

                    <div class="row mt-3 d-flex align-items-center justify-content-end justify-content-md-center">
                        <div class="d-flex justify-content-center mb-2">
                            <h5 class="card-title text-md-center">{{ $product->name }}</h5>
                        </div>
                        <p class="mb-2 fs-6 text-success">{{ $product->description }}</p>
                        @foreach($product->product_details as $detail)
                        <div class="col-auto d-flex align-items-center gap-3 mb-2">
                            <button class="btn btn-success rounded-0 d-flex align-items-center">
                                {{ $detail->variant->name }}
                            </button>

                            <p>Rp.{{ number_format($detail->harga_jual, 0, ',', '.') }}</p>

                        </div>
                        @endforeach
                    </div>
                    @auth
                    <a href="#" class="btn btn-success w-100 mt-3 rounded-0 text-white">
                        Add
                    </a>
                    @endauth
                </div>
            </div>

        </div>
        @empty
            <div class="col-12">
                <p class="text-center">No products found.</p>
            </div>
        @endforelse
        



    </div>
    <!-- pagination -->
    <div class="pagination-wrapper">
        @if($products->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>

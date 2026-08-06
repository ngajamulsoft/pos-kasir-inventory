<div>
    <div class="row">
            <h1 class="title-2 mt-5" style="color: #0A0C0B;">Our Signature Dishes</h1>
            <div class="d-flex justify-content-center mt-3">
                <ul class="nav gap-2">

                    <li>
                        <button wire:click="filterCategory('all')" class="btn {{ $selectedCategory = 'all' ? 'btn-outline-primary border-0' : 'btn-outline-primary' }} rounded-5 ">All</button>
                    </li>
                    @foreach($categories as $category)
                    <li>
                        <button
                        wire:click="filterCategory('{{ $category->name }}')"
                        class="btn {{ $selectedCategory == $category->name ? 'btn-outline-primary border-0' : 'btn-outline-primary' }} rounded-5 "
                        >{{ $category->name }}
                        </button>
                    </li>
                        
                    @endforeach
                </ul>
            </div>
            
        </div>
        <div class="row mt-3">

                @forelse($products as $product)
                <div class="col-6 col-md-4 col-lg-2 d-flex justify-content-center">
                    <div class="d-flex flex-column align-items-center justify-content-center">

                        <a href="" class="btn-menu">
                            <img src="{{ $product->image ? asset($product->image) : 'https://placehold.co/200x200' }}" alt="img-fluid">
                        </a>
                        <p class="my-2 mb-0 fw-bold text-uppercase">{{ $product->name }}</p>
                        @foreach($product->product_details as $detail)
                        <div class="row d-flex mb-2 align-items-center">
                            <div class="col-6 justify-content-end d-flex">

                                <span class="btn btn-outline-success btn-sm">{{ $detail->variant->name }}</span>
                            </div>
                            <div class="col-6 ">

                                <span class="fw-bold" style="color: #004122;">{{ number_format($detail->harga_jual, 0, ',', '.') }}</span>
                            </div>
                        </div>
                            @endforeach
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <p class="text-center">No products found.</p>
                </div>
                @endforelse
                
                
        </div>
</div>

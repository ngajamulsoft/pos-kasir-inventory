<div>
   <main class="row">
        <div class="topbar d-flex align-items-center justify-content-between">
            <div class="search-box w-100 d-flex align-items-center px-3 py-2 flex-grow-1 me-3" style="max-width:none;">
                <i class="fa fa-search tex-muted me-2"></i>
                <input wire:model.live.debounce.500ms="search" type="text" class="form-control form-control-sm p-0" placeholder="Cari Produk..." style="background-color: #F5F6FA; border:none;">
            </div>

            <div class="d-flex align-items-center gap-3">
            <i class="bi bi-bell fs-5 text-muted"></i>
            <div class="d-flex align-items-center gap-2">
                <a href="" class="cart-icon position-relative">
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">2</span>
                    <i class="fa fa-shopping-cart "></i>
                </a>
                
            </div>
            </div>
        </div>
        <div class="col-lg-8 col-md-9 p-4">
            <h6 class="fw-bold mb-3">Categories</h6>
            <!-- jika dibawah md muncul -->
            <div class="d-md-none">
                <div class="dropdown bootstrap-select">
                    
                    <button type="button" class="btn dropdown-toggle btn-light w-100"
                        data-toggle="dropdown" role="button" aria-expanded="false">
                        Pilih Kategori
                    </button>
                    <ul class="dropdown-menu w-100">
                        <li>
                            <button wire:click="filterCategory('all')" class="dropdown-item" >All Menu</button>
                        </li>
                        @foreach ($categories as $category )
                            
                        <li>
                            <button wire:click="filterCategory('{{ $category->name }}')" class="dropdown-item" >{{ $category->name }}</button>
                        </li>
                        @endforeach
                    
                        
                    </ul>
                </div>
            </div>

            <!-- jika md keatas muncul -->
            <div class="d-none d-md-flex gap-2 flex-wrap mb-4">
                <button wire:click="filterCategory('all')"  class="{{ $selectedCategory == 'all' ? 'category-box active' : 'category-box' }}">All Menu</button>
                
                @foreach ($categories as $category )
                    
                <button wire:click="filterCategory('{{ $category->name }}')"  class="{{ $selectedCategory == $category->name ? 'category-box active' : 'category-box' }}">{{ $category->name }}</button>
                @endforeach

            </div>
        </div>
        <div class="col-lg-8 col-md-9">
            <div class="row g-3">
                @foreach($products as $product)
                    <div class="col-md-4 col-sm-6" wire:key="{{ $product->id }}">
                        <div class="card food-card position-relative">
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">2</span>
                            <div class="food-thumb card-body ">
                                <img src="{{ $product->image ? asset($product->image) : 'https://placehold.co/200x200' }}" alt="" class="img-fluid w-100">
                            </div>
                            <p class="fw-bold mb-1">{{ $product->name }}</p>
                            @foreach ($product->product_details as $detail)
                                
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <button class="btn btn-sm btn-filter">{{ $detail->variant->name }}</button>
                                    <span class="fw-bold" style="color:#F0562D;">Rp.{{ number_format($detail->harga_jual, 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                            
                        </div>
                    </div>
                    
                    @endforeach
                    @if($products->count() < $totalProducts)
                        <div
                            wire:key="load-more-{{ $limit }}"
                            x-data
                            x-init="const observer = new IntersectionObserver(([entry]) => { if (entry.isIntersecting) { observer.disconnect(); $wire.loadMore(); } }); observer.observe($el)"
                            wire:loading.remove="loadMore"
                            class="text-center py-4"
                        >
    
                            Scroll untuk memuat lagi...
                        </div>
    
                        <div wire:loading="loadMore" class="text-center py-4">
                            Loading...
                        </div>
                    @endif
                    
            </div>
        </div>
        <aside class="col-lg-4 col-md-3 p-4 sticky-col" style="height:100vh; overflow-y:auto">
            <div class="invoice-panel">
                <h6 class="fw-bold mb-3">Invoice</h6>
                <div id="invoiceList">
                    <div class="invoice-item">
                        <p class="invoice-name">Kebab Tuna</p>
                        <div class="invoice-variant">
                            <div class="d-flex align-items-center gap-2">

                                <div class="variant-count fw-bold">2</div>
                                <span class="variant-name">Small</span>
                                <button type="button" class="btn btn-filter btn-sm fw-bold" style="border-radius:5px;">-</button>
                                <button type="button" class="btn btn-filter btn-sm fw-bold" style="border-radius:5px;">+</button>
                            </div>
                            <div class="price">
                                <span class="fw-bold" style="color:#F0562D;">Rp. 20.000</span>
                            </div>
                        </div>
                        <div class="invoice-variant">
                            <div class="d-flex align-items-center gap-2">

                                <div class="variant-count fw-bold">2</div>
                                <span class="variant-name">Small</span>
                                <button type="button" class="btn btn-filter btn-sm fw-bold" style="border-radius:5px;">-</button>
                                <button type="button" class="btn btn-filter btn-sm fw-bold" style="border-radius:5px;">+</button>
                            </div>
                            <div class="price">
                                <span class="fw-bold" style="color:#F0562D;">Rp. 20.000</span>
                            </div>
                        </div>
                        <div class="invoice-variant">
                            <div class="d-flex align-items-center gap-2">

                                <div class="variant-count fw-bold">2</div>
                                <span class="variant-name">Small</span>
                                <button type="button" class="btn btn-filter btn-sm fw-bold" style="border-radius:5px;">-</button>
                                <button type="button" class="btn btn-filter btn-sm fw-bold" style="border-radius:5px;">+</button>
                            </div>
                            <div class="price">
                                <span class="fw-bold" style="color:#F0562D;">Rp. 20.000</span>
                            </div>
                        </div>
                    </div>
                    <div class="invoice-item">
                        <p class="invoice-name">Kebab Tuna</p>
                        <div class="invoice-variant">
                            <div class="d-flex align-items-center gap-2">

                                <div class="variant-count fw-bold">2</div>
                                <span class="variant-name">Small</span>
                                <button type="button" class="btn btn-filter btn-sm fw-bold" style="border-radius:5px;">-</button>
                                <button type="button" class="btn btn-filter btn-sm fw-bold" style="border-radius:5px;">+</button>
                            </div>
                            <div class="price">
                                <span class="fw-bold" style="color:#F0562D;">Rp. 20.000</span>
                            </div>
                        </div>
                        <div class="invoice-variant">
                            <div class="d-flex align-items-center gap-2">

                                <div class="variant-count fw-bold">2</div>
                                <span class="variant-name">Small</span>
                                <button type="button" class="btn btn-filter btn-sm fw-bold" style="border-radius:5px;">-</button>
                                <button type="button" class="btn btn-filter btn-sm fw-bold" style="border-radius:5px;">+</button>
                            </div>
                            <div class="price">
                                <span class="fw-bold" style="color:#F0562D;">Rp. 20.000</span>
                            </div>
                        </div>
                        <div class="invoice-variant">
                            <div class="d-flex align-items-center gap-2">

                                <div class="variant-count fw-bold">2</div>
                                <span class="variant-name">Small</span>
                                <button type="button" class="btn btn-filter btn-sm fw-bold" style="border-radius:5px;">-</button>
                                <button type="button" class="btn btn-filter btn-sm fw-bold" style="border-radius:5px;">+</button>
                            </div>
                            <div class="price">
                                <span class="fw-bold" style="color:#F0562D;">Rp. 20.000</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="summary-box">
                    <p class="fw-bold mb-2" style="font-size: .85rem;color:#1F2937;">Payment Summary</p>
                    <div class="summary-row">
                        <span>Sub Total</span>
                        <span>Rp. 20.000</span>
                    </div>
                    <div class="summary-row">
                        <span>Discount</span>
                        <span>Rp. 0</span>
                    </div>
                    <hr class="my-2" style="border-color:#1F2937;">
                    <div class="summary-row summary-total">
                        <span>Total Payment</span>
                        <span>Rp. 20.000</span>
                    </div>
                </div>
                <p class="fw-bold mt-3" style="font-size: .85rem;color:#1F2937;">Payment Method</p>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <button type="button" class="payment-icon active">
                            <i class="fa fa-money me-2"></i>
                            <span class="fw-bold">Cash</span>
                        </button>
                    </div>
                    <div class="col-6">
                        <button type="button" class="payment-icon ">
                            <i class="fa fa-barcode me-2"></i>
                            <span class="fw-bold">QRIS</span>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn btn-filter w-100">Proses Pembayaran</button>
            </div>
        </aside>
   </main>
</div>

<div>
   <main class="row">
        <div class="topbar d-flex align-items-center justify-content-between">
            <div class="search-box d-flex align-items-center px-3 py-2 flex-grow-1 me-3" style="max-width:320px;">
                <i class="fa fa-search tex-muted me-2"></i>
                <input type="text" class="form-control form-control-sm p-0" placeholder="Cari Produk..." style="background-color: #F5F6FA; border:none;">
            </div>
            <button class="btn btn-filter d-flex align-items-center gap-2" type="submit">
                Search
                <i class="fa fa-search"></i>
            </button>
            <div class="d-flex align-items-center gap-3 ms-auto">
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
            <div class="d-flex gap-2 flex-wrap mb-4">
                <button type="button" class="category-box">Makanan</button>
                <button type="button" class="category-box">Minuman</button>
            </div>
        </div>
        <div class="col-lg-8 col-md-9">
            <div class="row g-3">
                <div class="col-md-4 col-sm-6">
                    <div class="food-card position-relative">
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">2</span>
                        <div class="food-thumb">
                            <img src="{{ asset('frontend/assets/images/kebab tuna.png') }}" alt="" class="img-fluid">
                        </div>
                        <p class="fw-bold mb-1">Kebab</p>
                        <div class="d-flex justify-content-between align-items-center mb-2 wra">
                            <button class="btn btn-sm btn-filter">Small</button>
                            <span class="fw-bold" style="color:#F0562D;">Rp. 10.000</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <button class="btn btn-sm btn-filter">Big</button>
                            <span class="fw-bold" style="color:#F0562D;">Rp. 12.000</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="food-card position-relative">

                        <div class="food-thumb">
                            <img src="{{ asset('frontend/assets/images/kebab tuna.png') }}" alt="" class="img-fluid">
                        </div>
                        <p class="fw-bold mb-1">Kebab</p>
                        <div class="d-flex justify-content-between align-items-center mb-2 wra">
                            <button class="btn btn-sm btn-filter">Small</button>
                            <span class="fw-bold" style="color:#F0562D;">Rp. 10.000</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <button class="btn btn-sm btn-filter">Big</button>
                            <span class="fw-bold" style="color:#F0562D;">Rp. 12.000</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="food-card position-relative">

                        <div class="food-thumb">
                            <img src="{{ asset('frontend/assets/images/kebab tuna.png') }}" alt="" class="img-fluid">
                        </div>
                        <p class="fw-bold mb-1">Kebab</p>
                        <div class="d-flex justify-content-between align-items-center mb-2 wra">
                            <button class="btn btn-sm btn-filter">Small</button>
                            <span class="fw-bold" style="color:#F0562D;">Rp. 10.000</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <button class="btn btn-sm btn-filter">Big</button>
                            <span class="fw-bold" style="color:#F0562D;">Rp. 12.000</span>
                        </div>
                    </div>
                </div>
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

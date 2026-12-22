<div class="nk-sidebar">           
            <div class="nk-nav-scroll">
                <ul class="metismenu" id="menu">
                    <li class="nav-label">Dashboard</li>
                    <li>
                        <a class="has-arrow" href="javascript:void(0)" aria-expanded="false">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
                        <path d="M0 0h24v24H0z" fill="none" />
                        <path fill="currentColor" d="M14 9q-.425 0-.712-.288T13 8V4q0-.425.288-.712T14 3h6q.425 0 .713.288T21 4v4q0 .425-.288.713T20 9zM4 13q-.425 0-.712-.288T3 12V4q0-.425.288-.712T4 3h6q.425 0 .713.288T11 4v8q0 .425-.288.713T10 13zm10 8q-.425 0-.712-.288T13 20v-8q0-.425.288-.712T14 11h6q.425 0 .713.288T21 12v8q0 .425-.288.713T20 21zM4 21q-.425 0-.712-.288T3 20v-4q0-.425.288-.712T4 15h6q.425 0 .713.288T11 16v4q0 .425-.288.713T10 21z" />
                        </svg>
                        <span class="nav-text">Dashboard</span>
                        </a>
                        <ul aria-expanded="false">
                            <li><a href="index.html">Admin Overview</a></li>

                            
                        </ul>
                    </li>
                    
                    <li><a class="has-arrow" href="javascript:void(0)" aria-expanded="false"><i class="fa fa-bars"></i><span class="nav-text">Products</span></a>
                        <ul aria-expanded="false">
                            <li><a href="{{ route('products.categories.index') }}">Categories</a></li>
                            <li><a href="{{ route('products.products.index') }}">Products</a></li>
                            <li><a href="{{ route('products.variants.index') }}">Variants</a></li>
                        </ul>
                    </li>
                    <li class="nav-label">Content Management</li>
                    <li><a class="has-arrow" href="javascript:void(0)" aria-expanded="false"><i class="fa fa-mobile"></i><span class="nav-text">CMS</span></a>
                        <ul aria-expanded="false">
                            <li><a href="{{ route('cms.header.index') }}">Header</a></li>
                            <li><a href="{{ route('cms.about.index') }}">About</a></li>
                            <li><a href="{{ route('cms.footer.index') }}">Footer</a></li>
                        </ul>
                    </li>
                    
                    <li class="nav-label">POS - Point Of Sale</li>
                    <li><a href="{{ route('pos.transaksi.index') }}" aria-expanded="false"><i class="fa fa-diamond"></i><span class="nav-text">Transaksi</span></a></li>
                    <li><a href="{{ route('transaction.history') }}" aria-expanded="false"><i class="fa fa-puzzle-piece"></i><span class="nav-text">History</span></a></li>
                    
                    <li class="nav-label">Inventory management</li>
                    
                    <li><a class="has-arrow" href="javascript:void(0)" aria-expanded="false"><i class="fa fa-globe"></i><span class="nav-text">Inventory</span></a>
                        <ul aria-expanded="false">
                            <li><a href="{{ route('inventory.raw_materials') }}">Raw Materials</a></li>
                            <li><a href="{{ route('inventory.supplier') }}">Suppliers</a></li>
                            <li><a href="{{ route('inventory.purchases') }}">Purchasing</a></li>
                            <li><a href="{{ route('inventory.stock_movements') }}">Stock Movement</a></li>   
                        </ul>
                    </li>

                </ul>
            </div>
        </div>
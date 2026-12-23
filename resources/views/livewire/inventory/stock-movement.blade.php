@section('title', 'Stock Movement')
<div>
    <div class="d-flex justify-content-end align-items-center mb-3">
        <button type="button" class="btn btn-primary">
            <i class="fa fa-plus me-1"></i>
            Stock Movement
        </button>
    </div>

<div>
    {{-- ===== FILTER RENTANG TANGGAL ===== --}}
    <div class="card mb-3">
        <div class="card-body">
            <div class="card-title">Stock Movements</div>
            {{-- Tombol pilihan cepat --}}
            <div class="d-flex flex-wrap gap-2 mb-3">
                <button type="button"
                    wire:click="setQuickRange('today')"
                    class="btn btn-sm {{ $quickRange === 'today' ? 'btn-primary' : 'btn-outline-primary' }}">
                    Hari ini
                </button>

                <button type="button"
                    wire:click="setQuickRange('7days')"
                    class="btn btn-sm {{ $quickRange === '7days' ? 'btn-primary' : 'btn-outline-primary' }}">
                    7 hari
                </button>

                <button type="button"
                    wire:click="setQuickRange('month')"
                    class="btn btn-sm {{ $quickRange === 'month' ? 'btn-primary' : 'btn-outline-primary' }}">
                    Bulan ini
                </button>
            </div>

            {{-- Input tanggal manual --}}
            <div class="row g-2 align-items-end">
                <div class="col-6 col-md-3">
                    <label class="form-label small mb-1">Dari tanggal</label>
                    <input type="date"
                        class="form-control"
                        wire:model.lazy="startDate"
                        max="{{ $endDate }}">
                </div>

                <div class="col-6 col-md-3">
                    <label class="form-label small mb-1">Sampai tanggal</label>
                    <input type="date"
                        class="form-control"
                        wire:model.lazy="endDate"
                        min="{{ $startDate }}">
                </div>

                <div class="col-12 col-md-2">
                    <button type="button"
                        wire:click="resetFilter"
                        class="btn btn-outline-secondary w-100">
                        Reset
                    </button>
                </div>
            </div>

        </div>
    </div>

    {{-- ===== TABEL (isi sesuai tabelmu) ===== --}}
    {{-- @forelse ($movements as $movement) ... @empty ... @endforelse --}}

    
</div>

    <div class="row mb-3">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card stat-card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-success mb-1 small">Total Masuk</p>
                            <h3 class="mb-0 font-weight-bold text-dark">Rp. {{ number_format(
                                $movements
                                    ->where('direction', 'in')
                                    ->sum(fn($movement) => abs($movement->quantity) * $movement->unit_price),
                                0,
                                ',',
                                '.'
                            ) }} </h3>
                        </div>
                        <div class="stat-icon bg-orange-soft text-orange rounded-circle d-flex align-items-center justify-content-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="text-success">
                                <path d="M0 0h24v24H0z" fill="none" />
                                <g fill="none">
                                    <path fill="currentColor" d="M16.23 21.28c2.83 0 4.24 0 5.12-.88s.88-2.3.88-5.12v-2.27c0-2.83 0-4.24-.88-5.12S19.05 7 16.23 7H7.77c-2.83 0-4.24 0-5.12.88s-.88 2.29-.88 5.12v2.27c0 2.83 0 4.24.88 5.12s2.3.88 5.12.88z" opacity=".2" />
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M1.77 13.28v-.27c0-2.83 0-4.24.88-5.12S4.95 7 7.77 7h8.46c2.83 0 4.24 0 5.12.88s.88 2.29.88 5.12v.27c0 3.77 0 5.66-1.17 6.83s-3.06 1.17-6.83 1.17H9.77c-3.77 0-5.66 0-6.83-1.17s-1.17-3.06-1.17-6.83" />
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m2.44 8.08l.77-1.34C4.33 4.78 4.9 3.8 5.83 3.26s2.06-.54 4.32-.54h3.78c2.39 0 3.58 0 4.54.6c.97.58 1.5 1.65 2.59 3.77l.5 1m-5.96 6.92l-.77.77c-1.33 1.34-2 2-2.83 2s-1.5-.66-2.83-2l-.77-.77M12 10.9v6.53" />
                                </g>
                            </svg>


                        </div>
                    </div>
                    
                </div>
            </div>

        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card stat-card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-danger mb-1 small">Total Keluar</p>
                            <h3 class="mb-0 font-weight-bold text-dark">Rp. {{ number_format(
                                $movements
                                    ->where('direction', 'out')
                                    ->sum(fn($movement) => abs($movement->quantity) * $movement->unit_price),
                                0,
                                ',',
                                '.'
                            ) }} </h3>
                        </div>
                        <div class="stat-icon bg-orange-soft text-orange rounded-circle d-flex align-items-center justify-content-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="text-danger">
                                <path d="M0 0h24v24H0z" fill="none" />
                                <g fill="none">
                                    <path fill="currentColor" d="M16.23 21.28c2.83 0 4.24 0 5.12-.88s.88-2.3.88-5.12v-2.27c0-2.83 0-4.24-.88-5.12S19.05 7 16.23 7H7.77c-2.83 0-4.24 0-5.12.88s-.88 2.29-.88 5.12v2.27c0 2.83 0 4.24.88 5.12s2.3.88 5.12.88z" opacity=".2" />
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M1.77 13.28v-.27c0-2.83 0-4.24.88-5.12S4.95 7 7.77 7h8.46c2.83 0 4.24 0 5.12.88s.88 2.29.88 5.12v.27c0 3.77 0 5.66-1.17 6.83s-3.06 1.17-6.83 1.17H9.77c-3.77 0-5.66 0-6.83-1.17s-1.17-3.06-1.17-6.83" />
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m2.44 8.08l.77-1.34C4.33 4.78 4.9 3.8 5.83 3.26s2.06-.54 4.32-.54h3.78c2.39 0 3.58 0 4.54.6c.97.58 1.5 1.65 2.59 3.77l.5 1M15.6 13.6l-.77-.77c-1.33-1.33-2-2-2.83-2s-1.5.67-2.83 2l-.77.77m3.6 4.12v-6.54" />
                                </g>
                            </svg>

                            </svg>


                        </div>
                    </div>
                    
                </div>
            </div>

        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card stat-card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <p class="text-primary mb-1 small">Jumlah Transaksi</p>
                            <h3 class="mb-0 font-weight-bold text-dark">{{ count($movements) }} kali </h3>
                        </div>
                        <div class="stat-icon bg-orange-soft text-orange rounded-circle d-flex align-items-center justify-content-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="text-primary">
                                <path d="M0 0h24v24H0z" fill="none" />
                                <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                    <path fill="currentColor" fill-opacity=".4" d="M2 6C2 3.7909 3.7909 2 6 2L18 2C20.2091 2 22 3.7909 22 6L22 18C22 20.2091 20.2091 22 18 22L6 22C3.7909 22 2 20.2091 2 18L2 6Z" stroke="none" />
                                    <path d="M3 6C3 4.3431 4.3431 3 6 3L18 3C19.6569 3 21 4.3431 21 6L21 18C21 19.6569 19.6569 21 18 21L6 21C4.3431 21 3 19.6569 3 18L3 6ZM3 9L7 13L10 10L15 15L17 13L21 17" />
                                </g>
                            </svg>


                            </svg>


                        </div>
                    </div>
                    <div class="d-flex justify-content-center">
                        <span class="text-primary small">{{ $movements->where('direction','in')->count() }} Masuk | {{ $movements->where('direction','out')->count() }} Keluar</span>
                    </div>
                    
                </div>
            </div>

        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card stat-card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <p class="text-warning mb-1 small">Bahan Stok Menipis</p>
                            <h3 class="mb-0 font-weight-bold text-dark">{{
                                
                            \App\Models\RawMaterial::lowStock()->count()
                            }} Bahan </h3>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="text-warning">
                            <path d="M0 0h24v24H0z" fill="none" />
                            <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5">
                                <path fill="currentColor" d="M3 6a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v14a2 2 0 0 1 -2 2H5a2 2 0 0 1 -2 -2Z" opacity=".2" stroke="none" />
                                <path d="M3 6a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v14a2 2 0 0 1 -2 2H5a2 2 0 0 1 -2 -2Z" />
                                <path d="M4 8h16" />
                                <path d="M12 4v4" />
                                <path d="m10 13 4 4" />
                                <path d="m14 13 -4 4" />
                            </g>
                        </svg>

                    </div>
                    <div class="d-flex justify-content-center">
                        <a href="">
                            <span class="small">Lihat Detail</span>
                        </a>
                    </div>
                    
                </div>
            </div>

        </div>
    </div>

    <div class="row mb-3">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Nama Bahan</th>
                                <th>Type</th>
                                <th>Jumlah (Unit)</th>
                                <th>Harga Satuan</th>
                                <th>Total</th>
                                <th>Sumber</th>
                                <th>User</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($movements as $movement)
                            <tr>

                                <td>{{ \Carbon\Carbon::parse($movement->movement_date)->format('d M Y') }}</td>
                                <td>{{ $movement->rawMaterial->name }}</td>
                                <td>
                                    <span class="badge badge-{{ $movement->direction_class }}">
                                        {{ $movement->direction }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center align-items-center gap-2">

                                        {{ $movement->abs_quantity }} 
                                        <span class="text-primary">
                                            {{ $movement->rawMaterial->unit }}
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    Rp.{{ number_format($movement->unit_price),0,',','.' }}
                                </td>
                                <td>Rp.{{ number_format($movement->abs_quantity * $movement->unit_price),0,',','.' }}</td>
                                <td>{{ $movement->reference_type_label }}</td>
                                <td>{{ $movement->user->name }}</td>
                            </tr>
                            @empty
                            <tr>

                                <td colspan="9" class="text-center">
                                    <span class="text-primary">Data Stock Movement Kosong</span>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>

                    {{-- Pagination --}}
                    {{ $movements->links() }}
                </div>
            </div>
        </div>
    </div>
   
</div>

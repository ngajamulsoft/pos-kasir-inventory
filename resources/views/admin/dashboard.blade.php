@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')
@section('content')

<div class="container-fluid">
    <div class="row justify-content-between mb-4">
        <div class="col-12 d-flex flex-column flex-md-row align-items-center justify-content-between">
            <h2 class="page-heading mb-3 mb-md-0">Dashboard Admin</h2>
            <div class="d-flex gap-2">
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-outline-primary active" data-period="today">Hari Ini</button>
                    <button type="button" class="btn btn-outline-primary" data-period="week">Minggu Ini</button>
                    <button type="button" class="btn btn-outline-primary" data-period="month">Bulan Ini</button>
                </div>
            </div>
        </div>
    </div>

    @if(session('message'))
        <div class="alert alert-{{ session('type','danger') }} alert-dismissible fade show">
            <button type="button" class="close h-100" data-dismiss="alert" aria-label="Close"><span class="mdi mdi-close"></span></button>
            {{ session('message') }}
        </div>
    @endif

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card stat-card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1 small">Total Penjualan Bulan Ini</p>
                            <h3 class="mb-0 font-weight-bold text-dark">Rp {{ number_format($totalSales, 0, ',', '.') }}</h3>
                        </div>
                        <div class="stat-icon bg-orange-soft text-orange rounded-circle d-flex align-items-center justify-content-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="1.5em" height="1.5em" viewBox="0 0 24 24"><path fill="currentColor" d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10s10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8s8 3.59 8 8s-3.59 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
                        </div>
                    </div>
                    <div class="mt-3">
                        <small class="text-success"><i class="mdi mdi-trending-up"></i> +12% dari bulan lalu</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card stat-card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1 small">Penjualan Hari Ini</p>
                            <h3 class="mb-0 font-weight-bold text-dark">Rp {{ number_format($todaySales, 0, ',', '.') }}</h3>
                        </div>
                        <div class="stat-icon bg-green-soft text-success rounded-circle d-flex align-items-center justify-content-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="1.5em" height="1.5em" viewBox="0 0 24 24"><path fill="currentColor" d="M11.8 10.9c-2.27-.59-3-1.2-3-2.15 0-1.09 1.01-1.97 2.25-1.97 1.25 0 2.25.88 2.25 1.97 0 1.02-.98 1.7-2.25 2.15zM20 4H4v2h16V4zm-8 14c-3.31 0-6-2.69-6-6s2.69-6 6-6s6 2.69 6 6s-2.69 6-6 6zm0-10c-2.21 0-4 1.79-4 4s1.79 4 4 4s4-1.79 4-4s-1.79-4-4-4z"/></svg>
                        </div>
                    </div>
                    <div class="mt-3">
                        <small class="text-muted">{{ $todayOrders }} transaksi hari ini</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card stat-card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1 small">Total Transaksi Bulan Ini</p>
                            <h3 class="mb-0 font-weight-bold text-dark">{{ $totalOrders }}</h3>
                        </div>
                        <div class="stat-icon bg-blue-soft text-primary rounded-circle d-flex align-items-center justify-content-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="1.5em" height="1.5em" viewBox="0 0 24 24"><path fill="currentColor" d="M20 6h-4V4c0-1.11-.89-2-2-2h-4c-1.11 0-2 .89-2 2v2H4c-1.11 0-1.99.89-1.99 2L2 18c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V8c0-1.11-.89-2-2-2zm-6 0h-4V4h4v2z"/></svg>
                        </div>
                    </div>
                    <div class="mt-3">
                        <small class="text-muted">{{ $todayOrders }} transaksi hari ini</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card stat-card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1 small">Produk Aktif</p>
                            <h3 class="mb-0 font-weight-bold text-dark">{{ $totalProducts }}</h3>
                        </div>
                        <div class="stat-icon bg-purple-soft text-purple rounded-circle d-flex align-items-center justify-content-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="1.5em" height="1.5em" viewBox="0 0 24 24"><path fill="currentColor" d="M20 6h-4V4c0-1.11-.89-2-2-2h-4c-1.11 0-2 .89-2 2v2H4c-1.11 0-1.99.89-1.99 2L2 18c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V8c0-1.11-.89-2-2-2zm-6 0h-4V4h4v2z"/></svg>
                        </div>
                    </div>
                    <div class="mt-3">
                        <small class="text-muted">{{ $totalCategories }} kategori</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Sales Chart -->
        <div class="col-xl-8 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 font-weight-bold">Grafik Penjualan 30 Hari Terakhir</h5>
                    <button type="button" class="btn btn-outline-primary" data-chart="orders">Lihat Data</button>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="height: 300px; position: relative;">
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Method & Quick Stats -->
        <div class="col-xl-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0 font-weight-bold">Metode Pembayaran</h5>
                </div>
                <div class="card-body">
                    <div class="mt-3">
                        @foreach($paymentMethodStats as $stat)
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-capitalize">{{ $stat->payment_method }}</span>
                                <div class="d-flex align-items-center">
                                    <span class="text-muted small mr-2">{{ $stat->count }} transaksi</span>
                                    <div class="progress" style="width: 80px; height: 6px;">
                                        <div class="progress-bar bg-orange" role="progressbar" 
                                             style="width: {{ $totalOrders > 0 ? ($stat->count / $totalOrders * 100) : 0 }}%"
                                             aria-valuenow="{{ $totalOrders > 0 ? ($stat->count / $totalOrders * 100) : 0 }}"
                                             aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-3 pt-3 border-top">
                        @foreach($paymentMethodStats as $stat)
                            <div class="mb-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-capitalize font-weight-medium">{{ $stat->payment_method }}</span>
                                    <span class="text-dark font-weight-bold">Rp {{ number_format($stat->total, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Transactions -->
        <div class="col-xl-8 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 font-weight-bold">Transaksi Terbaru</h5>
                    <a href="{{ route('transaction.history') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Invoice</th>
                                    <th>Tanggal</th>
                                    <th>Kasir</th>
                                    <th>Items</th>
                                    <th>Total</th>
                                    <th>Bayar</th>
                                    <th>Metode</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentTransactions as $transaction)
                                    <tr>
                                        <td><strong class="text-orange">{{ $transaction->invoice }}</strong></td>
                                        <td>{{ $transaction->transaction_date->format('d M Y H:i') }}</td>
                                        <td>{{ $transaction->user->name ?? '-' }}</td>
                                        <td>{{ $transaction->transaction_details->count() }}</td>
                                        <td class="font-weight-bold">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format($transaction->bayar, 0, ',', '.') }}</td>
                                        <td>
                                            <span class="badge badge-pill badge-info">{{ ucfirst($transaction->payment_method) }}</span>
                                        </td>
                                        <td>
                                            <a href="#" class="btn btn-sm btn-outline-secondary" title="Detail">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4 text-muted">Belum ada transaksi</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{-- Pagination --}}
                    @if($recentTransactions->hasPages())
                        <div class="card-footer bg-white border-0 p-3">
                            {{ $recentTransactions->appends(request()->except('transaksi_page'))->links('pagination::bootstrap-4') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Top Selling Products -->
        <div class="col-xl-4 mb-4">
            <div class="card border-0 shadow-sm mb-4 h-100">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 font-weight-bold">Produk Terlaris</h5>
                    <a href="{{ route('transaction.history') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    @forelse($topProducts as $index => $product)
                        <div class="border-bottom px-3 py-3 d-flex align-items-center {{ $loop->last ? 'border-0' : '' }}">
                            <div class="bg-orange-soft text-orange rounded-circle d-flex align-items-center justify-content-center mr-3" style="width: 32px; height: 32px; flex-shrink: 0;">
                                <span class="font-weight-bold small">{{ $topProducts->firstItem() + $loop->index }}</span>
                            </div>
                            <div class="flex-grow-1 min-width-0">
                                <h6 class="mb-0 text-truncate">{{ $product->product_name }}</h6>
                                <small class="text-muted">{{ $product->total_qty }} terjual</small>
                            </div>
                            <div class="text-right">
                                <div class="font-weight-bold text-dark">Rp {{ number_format($product->total_revenue, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted">Belum ada data penjualan</div>
                    @endforelse
                    {{-- Pagination --}}
                    @if($topProducts->hasPages())
                        <div class="card-footer bg-white border-0 p-3">
                            {{ $topProducts->appends(request()->except('produk_page'))->links('pagination::bootstrap-4') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Stock Alerts Card (Full Width) -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="mb-0 font-weight-bold">Peringatan Stok</h5>
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-outline-warning active" data-stock="low">Stok Rendah (≤10)</button>
                        <button type="button" class="btn btn-outline-danger" data-stock="out">Stok Habis (0)</button>
                    </div>
                    <small class="text-muted align-self-center">* Kolom stok belum tersedia di database</small>
                </div>
                <div class="card-body p-0">
                    <div class="row no-gutters">
                        <!-- Low Stock -->
                        <div class="col-md-6 border-right" id="lowStockContent">
                            <div class="p-3">
                                <h6 class="text-warning font-weight-bold mb-3">
                                    <i class="fa fa-exclamation-triangle mr-1"></i> Stok Rendah
                                </h6>
                                @forelse($lowStockProducts as $product)
                                    @foreach($product->product_details as $detail)
                                        <div class="border-bottom py-3 d-flex align-items-center {{ $loop->last ? 'border-0' : '' }}">
                                            <div class="flex-grow-1 min-width-0">
                                                <h6 class="mb-1 text-truncate">{{ $product->name }}</h6>
                                                <small class="text-muted">{{ $detail->variant_name ?? 'Default' }}</small>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <span class="badge badge-pill badge-warning mr-2 px-2 py-1">Sisa: {{ $detail->stock }}</span>
                                                <a href="#" class="btn btn-sm btn-outline-orange">Restock</a>
                                            </div>
                                        </div>
                                    @endforeach
                                @empty
                                    <div class="text-center py-4 text-muted">
                                        <i class="fa fa-check-circle text-success fa-2x mb-2"></i>
                                        <p class="mb-0">Tidak ada produk stok rendah</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                        <!-- Out of Stock -->
                        <div class="col-md-6" id="outStockContent" style="display: none;">
                            <div class="p-3">
                                <h6 class="text-danger font-weight-bold mb-3">
                                    <i class="fa fa-times-circle mr-1"></i> Stok Habis
                                </h6>
                                @forelse($outOfStockProducts as $product)
                                    @foreach($product->product_details as $detail)
                                        <div class="border-bottom py-3 d-flex align-items-center {{ $loop->last ? 'border-0' : '' }}">
                                            <div class="flex-grow-1 min-width-0">
                                                <h6 class="mb-1 text-truncate">{{ $product->name }}</h6>
                                                <small class="text-muted">{{ $detail->variant_name ?? 'Default' }}</small>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <span class="badge badge-pill badge-danger mr-2 px-2 py-1">Stok Habis</span>
                                                <a href="#" class="btn btn-sm btn-outline-orange">Restock</a>
                                            </div>
                                        </div>
                                    @endforeach
                                @empty
                                    <div class="text-center py-4 text-muted">
                                        <i class="fa fa-check-circle text-success fa-2x mb-2"></i>
                                        <p class="mb-0">Tidak ada produk stok habis</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
    // Chart.js Sales Chart
    const ctx = document.getElementById('salesChart').getContext('2d');
    const chartLabels = @json($chartLabels);
    const chartSales = @json($chartSales);
    const chartOrders = @json($chartOrders);

    let salesChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartLabels,
            datasets: [{
                label: 'Penjualan (Rp)',
                data: chartSales,
                borderColor: '#F0562D',
                backgroundColor: 'rgba(240, 86, 45, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.3,
                pointRadius: 3,
                pointHoverRadius: 5,
                pointBackgroundColor: '#F0562D',
                pointBorderColor: '#fff',
                pointBorderWidth: 2
            }, {
                label: 'Jumlah Transaksi',
                data: chartOrders,
                borderColor: '#3B82F6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.3,
                pointRadius: 3,
                pointHoverRadius: 5,
                pointBackgroundColor: '#3B82F6',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                yAxisID: 'y1'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                        font: { size: 12 }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0,0,0,0.8)',
                    padding: 12,
                    titleFont: { size: 13 },
                    bodyFont: { size: 12 },
                    callbacks: {
                        label: function(context) {
                            if (context.datasetIndex === 0) {
                                return context.dataset.label + ': Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                            return context.dataset.label + ': ' + context.parsed.y + ' transaksi';
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        maxTicksLimit: 10,
                        font: { size: 11 }
                    }
                },
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    grid: {
                        color: 'rgba(0,0,0,0.05)'
                    },
                    ticks: {
                        font: { size: 11 },
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    grid: {
                        drawOnChartArea: false
                    },
                    ticks: {
                        font: { size: 11 },
                        stepSize: 1
                    }
                }
            }
        }
    });

    // Payment Method Donut Chart
    const paymentCtx = document.getElementById('paymentMethodChart').getContext('2d');
    const paymentLabels = @json($paymentMethodStats->pluck('payment_method')->map(function($v) { return ucfirst($v); })->toArray());
    const paymentCounts = @json($paymentMethodStats->pluck('count')->toArray());
    const paymentColors = ['#F0562D', '#3B82F6', '#10B981', '#F59E0B', '#8B5CF6', '#EC4899'];

    new Chart(paymentCtx, {
        type: 'doughnut',
        data: {
            labels: paymentLabels,
            datasets: [{
                data: paymentCounts,
                backgroundColor: paymentColors,
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 15,
                        font: { size: 11 }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((context.parsed / total) * 100).toFixed(1);
                            return context.label + ': ' + context.parsed + ' (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });

    // Period filter buttons
    document.querySelectorAll('[data-period]').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('[data-period]').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            // TODO: Implement period filtering via AJAX
        });
    });

    // Chart type toggle
    document.querySelectorAll('[data-chart]').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('[data-chart]').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const type = this.dataset.chart;
            if (type === 'orders') {
                salesChart.data.datasets[0].hidden = true;
                salesChart.data.datasets[1].hidden = false;
            } else {
                salesChart.data.datasets[0].hidden = false;
                salesChart.data.datasets[1].hidden = true;
            }
            salesChart.update();
        });
    });

    // Stock alert tabs
    document.querySelectorAll('[data-stock]').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('[data-stock]').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const type = this.dataset.stock;
            document.getElementById('lowStockContent').style.display = type === 'low' ? 'block' : 'none';
            document.getElementById('outStockContent').style.display = type === 'out' ? 'block' : 'none';
        });
    });
</script>

<style>
    .stat-card {
        border-radius: 12px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.08) !important;
    }
    .stat-icon {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
    }
    .bg-orange-soft { background-color: #FFF1EC; }
    .text-orange { color: #F0562D; }
    .bg-green-soft { background-color: #ECFDF5; }
    .text-success { color: #10B981; }
    .bg-blue-soft { background-color: #EFF6FF; }
    .text-primary { color: #3B82F6; }
    .bg-purple-soft { background-color: #F5F3FF; }
    .text-purple { color: #8B5CF6; }
    .btn-outline-orange {
        color: #F0562D;
        border-color: #F0562D;
    }
    .btn-outline-orange:hover {
        background-color: #F0562D;
        color: #fff;
    }
    .badge-warning { background-color: #F59E0B; }
    .page-heading {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1F2937;
    }
    .card-header {
        padding: 1rem 1.25rem;
    }
    .card-body {
        padding: 1.25rem;
    }
    .table th {
        font-weight: 600;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #6B7280;
        border-top: none;
    }
    .table td {
        font-size: 0.875rem;
        vertical-align: middle;
    }
    .table-hover tbody tr:hover {
        background-color: #FAFAFA;
    }
    .progress {
        background-color: #E5E7EB;
        border-radius: 3px;
    }
    .progress-bar {
        border-radius: 3px;
    }
    @media (max-width: 767.98px) {
        .page-heading { font-size: 1.25rem; }
        .stat-icon { width: 40px; height: 40px; }
        .card-body { padding: 1rem; }
    }
</style>
@endpush
@endsection
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Product;
use App\Models\Category;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();
        $startOfWeek = Carbon::now()->startOfWeek();

        $totalSales = Transaction::where('transaction_date', '>=', $startOfMonth)->sum('total');
        $todaySales = Transaction::where('transaction_date', $today)->sum('total');
        $totalOrders = Transaction::where('transaction_date', '>=', $startOfMonth)->count();
        $todayOrders = Transaction::where('transaction_date', $today)->count();
        $totalProducts = Product::where('is_active', true)->count();
        $totalCategories = Category::count();

        // Stock alerts - return empty collections since stock column doesn't exist yet
        $lowStockProducts = collect();
        $outOfStockProducts = collect();

        // Recent Transactions - paginated (5 per page)
        $recentTransactionsQuery = Transaction::with('user', 'transaction_details')
            ->latest('transaction_date');
        $recentTransactions = $recentTransactionsQuery->paginate(5, ['*'], 'transaksi_page');

        // Top Products - paginated (5 per page)
        $topProductsQuery = TransactionDetail::select('product_name', DB::raw('SUM(qty) as total_qty'), DB::raw('SUM(subtotal) as total_revenue'))
            ->whereHas('transaction', function($q) use ($startOfMonth) {
                $q->where('transaction_date', '>=', $startOfMonth);
            })
            ->groupBy('product_name')
            ->orderByDesc('total_qty');
        $topProducts = $topProductsQuery->paginate(5, ['*'], 'produk_page');

        $dailySales = Transaction::select(
            DB::raw('DATE(transaction_date) as date'),
            DB::raw('SUM(total) as total_sales'),
            DB::raw('COUNT(*) as total_orders')
        )
            ->where('transaction_date', '>=', Carbon::now()->subDays(29))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        $chartLabels = [];
        $chartSales = [];
        $chartOrders = [];
        
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $chartLabels[] = Carbon::parse($date)->format('d M');
            $chartSales[] = $dailySales[$date]->total_sales ?? 0;
            $chartOrders[] = $dailySales[$date]->total_orders ?? 0;
        }

        $paymentMethodStats = Transaction::where('transaction_date', '>=', $startOfMonth)
            ->select('payment_method', DB::raw('COUNT(*) as count'), DB::raw('SUM(total) as total'))
            ->groupBy('payment_method')
            ->get();

        return view('admin.dashboard', compact(
            'totalSales', 'todaySales', 'totalOrders', 'todayOrders',
            'totalProducts', 'totalCategories',
            'lowStockProducts', 'outOfStockProducts',
            'recentTransactions', 'topProducts',
            'chartLabels', 'chartSales', 'chartOrders',
            'paymentMethodStats'
        ));
    }
}

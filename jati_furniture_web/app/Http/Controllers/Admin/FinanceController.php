<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FinanceController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!Auth::check() || Auth::user()->role !== 'admin') {
                return redirect()->route('home')->with('error', 'Akses ditolak. Anda tidak memiliki izin.');
            }
            return $next($request);
        });
    }

    public function index()
    {
        // 1. General Metrics (paid & not cancelled)
        $paidOrdersQuery = Order::where('payment_status', 'paid')
            ->where('status', '!=', 'cancelled');

        $totalRevenue = $paidOrdersQuery->sum('total_amount');
        $paidOrdersCount = $paidOrdersQuery->count();
        $averageOrderValue = $paidOrdersCount > 0 ? $totalRevenue / $paidOrdersCount : 0;

        // Total orders all status
        $allOrdersCount = Order::count();
        $successRate = $allOrdersCount > 0 ? ($paidOrdersCount / $allOrdersCount) * 100 : 0;

        // 2. Order Status Breakdown
        $statusBreakdown = Order::select('status', DB::raw('count(*) as count'), DB::raw('sum(total_amount) as amount'))
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        // 3. Payment Status Breakdown
        $paymentBreakdown = Order::select('payment_status', DB::raw('count(*) as count'), DB::raw('sum(total_amount) as amount'))
            ->groupBy('payment_status')
            ->get()
            ->keyBy('payment_status');

        // 4. Monthly Trend (using Collection grouping to be database-agnostic)
        $allPaidOrders = Order::where('payment_status', 'paid')
            ->where('status', '!=', 'cancelled')
            ->orderBy('created_at', 'asc')
            ->get();

        $monthlyTrend = $allPaidOrders->groupBy(function ($order) {
            return $order->created_at->format('F Y');
        })->map(function ($orders, $monthName) {
            return [
                'month' => $monthName,
                'orders_count' => $orders->count(),
                'revenue' => $orders->sum('total_amount'),
            ];
        })->values();

        // 5. Category Performance
        // Join orders -> order_details -> products -> categories
        $categorySales = DB::table('order_details')
            ->join('products', 'products.id', '=', 'order_details.product_id')
            ->join('categories', 'categories.id', '=', 'products.category_id')
            ->join('orders', 'orders.id', '=', 'order_details.order_id')
            ->where('orders.payment_status', 'paid')
            ->where('orders.status', '!=', 'cancelled')
            ->select(
                'categories.id',
                'categories.name',
                DB::raw('SUM(order_details.quantity) as total_qty'),
                DB::raw('SUM(order_details.quantity * order_details.price) as total_revenue')
            )
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('total_revenue', 'desc')
            ->get();

        // 6. Recent Paid Transactions
        $recentTransactions = Order::with('user')
            ->where('payment_status', 'paid')
            ->latest()
            ->take(8)
            ->get();

        return view('admin.finance.index', compact(
            'totalRevenue',
            'paidOrdersCount',
            'averageOrderValue',
            'successRate',
            'statusBreakdown',
            'paymentBreakdown',
            'monthlyTrend',
            'categorySales',
            'recentTransactions',
            'allOrdersCount'
        ));
    }
}

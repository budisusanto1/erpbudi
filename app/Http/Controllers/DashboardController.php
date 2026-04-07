<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\Customer;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_products' => Product::count(),
            'total_customers' => Customer::count(),
            'total_suppliers' => Supplier::count(),
            'total_transactions' => Transaction::count(),
            'low_stock_products' => Product::where('stock', '<=', DB::raw('min_stock'))->count(),
        ];

        $recentTransactions = Transaction::with(['customer', 'user'])
            ->latest()
            ->take(5)
            ->get();

        $monthlySales = Transaction::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('YEAR(created_at) as year'),
                DB::raw('SUM(grand_total) as total')
            )
            ->where('type', 'sale')
            ->whereYear('created_at', '2025')
            ->groupBy('month', 'year')
            ->orderBy('month')
            ->get();

        // Process monthly sales data for chart
        $processedMonthlySales = $monthlySales->map(function($sale) {
            $monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
            return [
                'month' => $monthNames[(int)$sale->month - 1],
                'total' => $sale->total
            ];
        });

        return view('dashboard.index', compact('stats', 'recentTransactions', 'processedMonthlySales'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display admin dashboard.
     */
    public function adminDashboard()
    {
        // Get statistics
        $totalSales = Sale::count();
        $totalRevenue = Sale::sum('total');
        $totalProducts = Product::count();
        $totalCashiers = User::where('role', 'cashier')->count();

        // Get sales data for last 7 days
        $salesData = Sale::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(total) as total')
        )
        ->where('created_at', '>=', now()->subDays(7))
        ->groupBy('date')
        ->orderBy('date', 'asc')
        ->get();

        // Prepare chart data
        $chartLabels = [];
        $chartData = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $dayName = now()->subDays($i)->locale('id')->isoFormat('dddd');
            
            $chartLabels[] = $dayName;
            
            $dayData = $salesData->firstWhere('date', $date);
            $chartData[] = $dayData ? floatval($dayData->total) : 0;
        }

        return view('admin.dashboard', compact(
            'totalSales',
            'totalRevenue',
            'totalProducts',
            'totalCashiers',
            'chartLabels',
            'chartData'
        ));
    }

    /**
     * Display cashier dashboard.
     */
    public function cashierDashboard()
    {
        $userId = Auth::id();

        // Get today's statistics for this cashier
        $todaySales = Sale::where('user_id', $userId)
            ->whereDate('created_at', today())
            ->count();

        $todayRevenue = Sale::where('user_id', $userId)
            ->whereDate('created_at', today())
            ->sum('total');

        $availableProducts = Product::where('status', 'active')
            ->where('stock', '>', 0)
            ->count();

        // Get recent transactions
        $recentSales = Sale::with('items.product')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('cashier.dashboard', compact(
            'todaySales',
            'todayRevenue',
            'availableProducts',
            'recentSales'
        ));
    }
}

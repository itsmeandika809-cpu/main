<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        // Add time to make sure we get full day range
        $startDateTime = $startDate . ' 00:00:00';
        $endDateTime = $endDate . ' 23:59:59';

        // Sales summary
        $sales = Sale::whereBetween('created_at', [$startDateTime, $endDateTime])
            ->with('user', 'items.product')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $totalSales = Sale::whereBetween('created_at', [$startDateTime, $endDateTime])->sum('total');
        $totalTransactions = Sale::whereBetween('created_at', [$startDateTime, $endDateTime])->count();
        $averageTransaction = $totalTransactions > 0 ? $totalSales / $totalTransactions : 0;

        // Top products
        $topProducts = DB::table('sale_items')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->whereBetween('sales.created_at', [$startDateTime, $endDateTime])
            ->select('sale_items.product_name', DB::raw('SUM(sale_items.quantity) as total_quantity'), DB::raw('SUM(sale_items.subtotal) as total_revenue'))
            ->groupBy('sale_items.product_name')
            ->orderBy('total_quantity', 'desc')
            ->limit(10)
            ->get();

        // Daily sales chart data
        $dailySales = Sale::whereBetween('created_at', [$startDateTime, $endDateTime])
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total) as total'))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        return view('admin.reports.index', compact(
            'sales',
            'totalSales',
            'totalTransactions',
            'averageTransaction',
            'topProducts',
            'dailySales',
            'startDate',
            'endDate'
        ));
    }

    public function export(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        // Add time to make sure we get full day range
        $startDateTime = $startDate . ' 00:00:00';
        $endDateTime = $endDate . ' 23:59:59';

        $sales = Sale::whereBetween('created_at', [$startDateTime, $endDateTime])
            ->with('user', 'items')
            ->orderBy('created_at', 'desc')
            ->get();

        $filename = 'laporan_penjualan_' . $startDate . '_to_' . $endDate . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($sales) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No Invoice', 'Tanggal', 'Kasir', 'Subtotal', 'Pajak', 'Diskon', 'Total', 'Dibayar', 'Kembalian', 'Metode Pembayaran']);

            foreach ($sales as $sale) {
                fputcsv($file, [
                    $sale->invoice_number,
                    $sale->created_at->format('Y-m-d H:i:s'),
                    $sale->user->name,
                    $sale->subtotal,
                    $sale->tax,
                    $sale->discount,
                    $sale->total,
                    $sale->paid,
                    $sale->change,
                    $sale->payment_method,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    /**
     * Display a listing of the resource for cashier.
     */
    public function index()
    {
        $sales = Sale::with('user', 'items.product')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('cashier.sales.index', compact('sales'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::where('status', 'active')
            ->where('stock', '>', 0)
            ->orderBy('name', 'asc')
            ->get();
        
        $qrisCode = \App\Models\Setting::get('qris_code', '');
        
        return view('cashier.sales.create', compact('products', 'qrisCode'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.price' => ['required', 'numeric', 'min:0'],
            'subtotal' => ['required', 'numeric', 'min:0'],
            'tax' => ['nullable', 'numeric', 'min:0'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'total' => ['required', 'numeric', 'min:0'],
            'paid' => ['required', 'numeric', 'min:0'],
            'change' => ['required', 'numeric', 'min:0'],
            'payment_method' => ['required', 'in:cash,debit,credit,qris'],
            'notes' => ['nullable', 'string'],
        ]);

        // Normalize monetary values: frontend may send integer values in cents
        // Ensure per-item price and sale totals fit the DB decimal scale
        $maxItemPrice = 99999999.99; // decimal(10,2) max
        $maxSaleValue = 9999999999.99; // decimal(12,2) max

        // Normalize sale-level fields if necessary
        $fieldsToNormalize = ['subtotal', 'tax', 'discount', 'total', 'paid', 'change'];
        foreach ($fieldsToNormalize as $f) {
            if (isset($validated[$f])) {
                $val = floatval($validated[$f]);
                if ($val > $maxSaleValue) {
                    // probably provided in cents -> convert to units
                    $val = $val / 100;
                }
                $validated[$f] = round($val, 2);
            }
        }

        // Normalize item prices
        foreach ($validated['items'] as $i => $it) {
            $price = floatval($it['price']);
            if ($price > $maxItemPrice) {
                // likely provided in cents
                $price = $price / 100;
            }
            $price = round($price, 2);
            $validated['items'][$i]['price'] = $price;
        }

        try {
            DB::beginTransaction();

            // Create sale
            $sale = Sale::create([
                'invoice_number' => Sale::generateInvoiceNumber(),
                'user_id' => Auth::id(),
                'subtotal' => $validated['subtotal'],
                'tax' => $validated['tax'] ?? 0,
                'discount' => $validated['discount'] ?? 0,
                'total' => $validated['total'],
                'paid' => $validated['paid'],
                'change' => $validated['change'],
                'payment_method' => $validated['payment_method'],
                'notes' => $validated['notes'] ?? null,
            ]);

            // Create sale items and update stock
            foreach ($validated['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                
                // Check stock availability
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Stok produk {$product->name} tidak mencukupi");
                }

                // Create sale item
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['quantity'] * $item['price'],
                ]);

                // Update product stock
                $product->decrement('stock', $item['quantity']);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil disimpan',
                'sale_id' => $sale->id,
                'invoice_number' => $sale->invoice_number,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Transaksi gagal: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Sale $sale)
    {
        // Check if user owns this sale (for cashier) or is admin
        if (Auth::user()->role !== 'admin' && $sale->user_id !== Auth::id()) {
            abort(403);
        }

        $sale->load('user', 'items.product');
        
        return view('cashier.sales.show', compact('sale'));
    }

    /**
     * Display sales history for admin.
     */
    public function adminIndex()
    {
        $sales = Sale::with('user', 'items.product')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('admin.sales.index', compact('sales'));
    }

    /**
     * Print receipt.
     */
    public function print(Sale $sale)
    {
        // Check if user owns this sale (for cashier) or is admin
        if (Auth::user()->role !== 'admin' && $sale->user_id !== Auth::id()) {
            abort(403);
        }

        $sale->load('user', 'items.product');
        
        return view('cashier.sales.print', compact('sale'));
    }
}

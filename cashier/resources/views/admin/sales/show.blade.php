<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Detail Transaksi - {{ $sale->invoice_number }}</title>
    
    <!-- Fonts -->
    <link href="https://fonts.bunny.net/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-purple-50 to-indigo-100 min-h-screen">
    <!-- Navigation Bar -->
    <nav class="bg-white shadow-lg border-b border-gray-200 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <div class="flex items-center space-x-8">
                        <div class="flex-shrink-0 flex items-center">
                            <div class="h-10 w-10 bg-gradient-to-br from-purple-600 to-indigo-600 rounded-xl flex items-center justify-center shadow-md">
                                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                </svg>
                            </div>
                            <span class="ml-3 text-xl font-bold text-gray-900">Cashier Admin</span>
                        </div>
                        <!-- Navigation Menu -->
                        <nav class="hidden md:flex space-x-4">
                            <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100 transition-colors">Dashboard</a>
                            <a href="{{ route('admin.reports.index') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100 transition-colors">Laporan</a>
                            <a href="{{ route('admin.sales.index') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-purple-600 bg-purple-50 transition-colors">Transaksi</a>
                        </nav>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2">
                        <svg class="h-5 w-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <span class="text-sm font-semibold text-gray-700">{{ Auth::user()->name }}</span>
                        <span class="px-2 py-1 text-xs font-semibold text-purple-700 bg-purple-100 rounded-full">Admin</span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-xl p-6 border border-gray-100 mb-6 no-print">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('admin.reports.index') }}" class="text-gray-600 hover:text-gray-900">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Detail Transaksi</h1>
                        <p class="text-gray-600">{{ $sale->invoice_number }}</p>
                    </div>
                </div>
                <button onclick="window.print()" class="bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-200 transform hover:scale-[1.02] shadow-lg hover:shadow-xl flex items-center space-x-2">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                    </svg>
                    <span>Cetak</span>
                </button>
            </div>
        </div>

        <!-- Transaction Info -->
        <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100 mb-6">
            <div class="grid grid-cols-2 gap-6 mb-6">
                <div>
                    <p class="text-sm text-gray-600 mb-1">No. Invoice</p>
                    <p class="text-lg font-bold text-gray-900">{{ $sale->invoice_number }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Tanggal & Waktu</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $sale->created_at->format('d M Y, H:i') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Kasir</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $sale->user->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Metode Pembayaran</p>
                    <span class="inline-block px-3 py-1 text-sm font-semibold text-blue-700 bg-blue-100 rounded-full">
                        {{ ucfirst($sale->payment_method) }}
                    </span>
                </div>
            </div>

            @if($sale->notes)
            <div class="pt-4 border-t border-gray-200">
                <p class="text-sm text-gray-600 mb-1">Catatan</p>
                <p class="text-gray-900">{{ $sale->notes }}</p>
            </div>
            @endif
        </div>

        <!-- Items Table -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden mb-6">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h2 class="text-xl font-bold text-gray-900">Produk yang Dibeli</h2>
            </div>
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Qty</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($sale->items as $item)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">
                                {{ $item->product ? $item->product->name : ($item->product_name ?? 'Produk Tidak Diketahui') }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            Rp {{ number_format($item->price, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $item->quantity }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Summary -->
        <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
            <div class="space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Subtotal</span>
                    <span class="font-semibold text-gray-900">Rp {{ number_format($sale->subtotal, 0, ',', '.') }}</span>
                </div>
                
                @if($sale->tax > 0)
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Pajak</span>
                    <span class="font-semibold text-gray-900">Rp {{ number_format($sale->tax, 0, ',', '.') }}</span>
                </div>
                @endif
                
                @if($sale->discount > 0)
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Diskon</span>
                    <span class="font-semibold text-red-600">- Rp {{ number_format($sale->discount, 0, ',', '.') }}</span>
                </div>
                @endif
                
                <div class="pt-3 border-t-2 border-gray-200">
                    <div class="flex justify-between">
                        <span class="text-lg font-bold text-gray-900">Total</span>
                        <span class="text-2xl font-bold text-purple-600">Rp {{ number_format($sale->total, 0, ',', '.') }}</span>
                    </div>
                </div>
                
                <div class="flex justify-between text-sm pt-3 border-t border-gray-200">
                    <span class="text-gray-600">Dibayar</span>
                    <span class="font-semibold text-gray-900">Rp {{ number_format($sale->paid, 0, ',', '.') }}</span>
                </div>
                
                @if($sale->change > 0)
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Kembalian</span>
                    <span class="font-semibold text-green-600">Rp {{ number_format($sale->change, 0, ',', '.') }}</span>
                </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>

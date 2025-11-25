<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pelanggan - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen">
        <!-- Navigation -->
        <nav class="bg-gradient-to-r from-purple-700 to-indigo-700 shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <a href="{{ route('admin.dashboard') }}" class="text-white font-bold text-xl">Cashier Admin</a>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('admin.dashboard') }}" class="text-white hover:bg-purple-600 px-3 py-2 rounded-md text-sm font-medium">Dashboard</a>
                        <a href="{{ route('admin.products.index') }}" class="text-white hover:bg-purple-600 px-3 py-2 rounded-md text-sm font-medium">Produk</a>
                        <a href="{{ route('admin.categories.index') }}" class="text-white hover:bg-purple-600 px-3 py-2 rounded-md text-sm font-medium">Kategori</a>
                        <a href="{{ route('admin.customers.index') }}" class="text-white bg-purple-600 px-3 py-2 rounded-md text-sm font-medium">Pelanggan</a>
                        <a href="{{ route('admin.users.index') }}" class="text-white hover:bg-purple-600 px-3 py-2 rounded-md text-sm font-medium">Pengguna</a>
                        <a href="{{ route('admin.sales.index') }}" class="text-white hover:bg-purple-600 px-3 py-2 rounded-md text-sm font-medium">Penjualan</a>
                        <a href="{{ route('admin.reports.index') }}" class="text-white hover:bg-purple-600 px-3 py-2 rounded-md text-sm font-medium">Laporan</a>
                        <a href="{{ route('admin.settings.index') }}" class="text-white hover:bg-purple-600 px-3 py-2 rounded-md text-sm font-medium">Pengaturan</a>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-white hover:bg-purple-600 px-3 py-2 rounded-md text-sm font-medium">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header -->
            <div class="mb-8 fade-in">
                <div class="flex items-center space-x-3 text-sm text-gray-600 mb-4">
                    <a href="{{ route('admin.customers.index') }}" class="hover:text-purple-600">Pelanggan</a>
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                    <span>{{ $customer->name }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Detail Pelanggan</h1>
                    <div class="flex space-x-3">
                        <a href="{{ route('admin.customers.edit', $customer) }}" 
                           class="bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-200 transform hover:scale-[1.02] shadow-lg hover:shadow-xl flex items-center space-x-2">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            <span>Edit Pelanggan</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Customer Info Card -->
            <div class="bg-gradient-to-r from-purple-50 to-indigo-50 border border-purple-200 rounded-xl p-6 mb-6 fade-in">
                <div class="flex items-start justify-between">
                    <div class="flex items-start space-x-6">
                        <div class="bg-white p-4 rounded-full shadow-md">
                            <svg class="h-12 w-12 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ $customer->name }}</h2>
                            <p class="text-gray-600 mb-3">ID: #{{ str_pad($customer->id, 5, '0', STR_PAD_LEFT) }}</p>
                            <div class="flex items-center space-x-4">
                                {!! $customer->membership_badge !!}
                                @if($customer->is_active)
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                                @else
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Nonaktif</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-600">Member sejak</p>
                        <p class="font-semibold text-gray-900">{{ $customer->created_at->format('d M Y') }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ $customer->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Customer Details -->
                <div class="lg:col-span-1 space-y-6">
                    <!-- Contact Information -->
                    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 fade-in">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-200">Informasi Kontak</h3>
                        <div class="space-y-4">
                            @if($customer->email)
                                <div class="flex items-start space-x-3">
                                    <svg class="h-5 w-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                    <div>
                                        <p class="text-sm text-gray-600">Email</p>
                                        <p class="font-medium text-gray-900">{{ $customer->email }}</p>
                                    </div>
                                </div>
                            @endif
                            
                            @if($customer->phone)
                                <div class="flex items-start space-x-3">
                                    <svg class="h-5 w-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                    <div>
                                        <p class="text-sm text-gray-600">Telepon</p>
                                        <p class="font-medium text-gray-900">{{ $customer->phone }}</p>
                                    </div>
                                </div>
                            @endif
                            
                            @if($customer->address)
                                <div class="flex items-start space-x-3">
                                    <svg class="h-5 w-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    <div>
                                        <p class="text-sm text-gray-600">Alamat</p>
                                        <p class="font-medium text-gray-900">{{ $customer->address }}</p>
                                    </div>
                                </div>
                            @endif
                            
                            @if(!$customer->email && !$customer->phone && !$customer->address)
                                <p class="text-gray-500 text-sm italic">Belum ada informasi kontak</p>
                            @endif
                        </div>
                    </div>

                    <!-- Customer Stats -->
                    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 fade-in">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-200">Statistik Pelanggan</h3>
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Total Poin</span>
                                <span class="font-semibold text-purple-600">{{ number_format($customer->points) }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Total Belanja</span>
                                <span class="font-semibold text-green-600">Rp {{ number_format($customer->total_spent, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Total Transaksi</span>
                                <span class="font-semibold text-blue-600">{{ $customer->sales->count() }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Rata-rata Belanja</span>
                                <span class="font-semibold text-indigo-600">
                                    Rp {{ number_format($customer->sales->count() > 0 ? $customer->total_spent / $customer->sales->count() : 0, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Sales -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 fade-in">
                        <div class="flex justify-between items-center mb-6 pb-2 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900">Riwayat Transaksi</h3>
                            <span class="text-sm text-gray-600">{{ $customer->sales->count() }} transaksi</span>
                        </div>
                        
                        @if($customer->sales->count() > 0)
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Transaksi</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Metode</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($customer->sales->take(10) as $sale)
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-4 py-3 whitespace-nowrap">
                                                    <span class="text-sm font-medium text-gray-900">#{{ str_pad($sale->id, 6, '0', STR_PAD_LEFT) }}</span>
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap">
                                                    <span class="text-sm text-gray-900">{{ $sale->created_at->format('d M Y') }}</span>
                                                    <div class="text-xs text-gray-500">{{ $sale->created_at->format('H:i') }}</div>
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap">
                                                    <span class="text-sm font-medium text-gray-900">Rp {{ number_format($sale->total_price, 0, ',', '.') }}</span>
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap">
                                                    <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                                        @if($sale->payment_method === 'cash') bg-green-100 text-green-700
                                                        @elseif($sale->payment_method === 'card') bg-blue-100 text-blue-700
                                                        @elseif($sale->payment_method === 'qris') bg-purple-100 text-purple-700
                                                        @else bg-gray-100 text-gray-700 @endif">
                                                        {{ ucfirst($sale->payment_method ?? '-') }}
                                                    </span>
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap">
                                                    <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                                        @if($sale->status === 'completed') bg-green-100 text-green-700
                                                        @elseif($sale->status === 'pending') bg-yellow-100 text-yellow-700
                                                        @else bg-red-100 text-red-700 @endif">
                                                        {{ ucfirst($sale->status ?? 'completed') }}
                                                    </span>
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap">
                                                    <a href="{{ route('admin.sales.show', $sale) }}" class="text-blue-600 hover:text-blue-900 font-medium text-sm">Lihat</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            
                            @if($customer->sales->count() > 10)
                                <div class="mt-4 text-center">
                                    <a href="{{ route('admin.sales.index') }}?customer_id={{ $customer->id }}" 
                                       class="text-purple-600 hover:text-purple-700 font-medium text-sm">
                                        Lihat semua transaksi →
                                    </a>
                                </div>
                            @endif
                        @else
                            <div class="text-center py-8">
                                <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                                <p class="text-gray-600">Belum ada transaksi</p>
                                <p class="text-gray-500 text-sm mt-1">Pelanggan ini belum melakukan pembelian</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

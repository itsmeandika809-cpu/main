<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pelanggan - Admin</title>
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
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header -->
            <div class="mb-8 fade-in">
                <div class="flex items-center space-x-3 text-sm text-gray-600 mb-4">
                    <a href="{{ route('admin.customers.index') }}" class="hover:text-purple-600">Pelanggan</a>
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                    <a href="{{ route('admin.customers.show', $customer) }}" class="hover:text-purple-600">{{ $customer->name }}</a>
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                    <span>Edit</span>
                </div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Edit Pelanggan</h1>
                <p class="text-gray-600">Perbarui informasi pelanggan</p>
            </div>

            <!-- Customer Info Card -->
            <div class="bg-gradient-to-r from-purple-50 to-indigo-50 border border-purple-200 rounded-xl p-4 mb-6 fade-in">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="bg-white p-3 rounded-full shadow-md">
                            <svg class="h-8 w-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">{{ $customer->name }}</h3>
                            <p class="text-sm text-gray-600">ID: #{{ str_pad($customer->id, 5, '0', STR_PAD_LEFT) }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        {!! $customer->membership_badge !!}
                        <p class="text-xs text-gray-600 mt-1">Member sejak {{ $customer->created_at->format('d M Y') }}</p>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 fade-in">
                <form action="{{ route('admin.customers.update', $customer) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <!-- Basic Information -->
                    <div class="mb-8">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-200">Informasi Dasar</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Pelanggan <span class="text-red-500">*</span></label>
                                <input type="text" name="name" id="name" required value="{{ old('name', $customer->name) }}"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                       placeholder="Masukkan nama pelanggan">
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                <input type="email" name="email" id="email" value="{{ old('email', $customer->email) }}"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                       placeholder="email@example.com">
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Telepon</label>
                                <input type="tel" name="phone" id="phone" value="{{ old('phone', $customer->phone) }}"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                       placeholder="08123456789">
                                @error('phone')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label for="membership_level" class="block text-sm font-medium text-gray-700 mb-2">Level Keanggotaan <span class="text-red-500">*</span></label>
                                <select name="membership_level" id="membership_level" required
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                    <option value="regular" {{ old('membership_level', $customer->membership_level) == 'regular' ? 'selected' : '' }}>Regular</option>
                                    <option value="silver" {{ old('membership_level', $customer->membership_level) == 'silver' ? 'selected' : '' }}>Silver</option>
                                    <option value="gold" {{ old('membership_level', $customer->membership_level) == 'gold' ? 'selected' : '' }}>Gold</option>
                                    <option value="platinum" {{ old('membership_level', $customer->membership_level) == 'platinum' ? 'selected' : '' }}>Platinum</option>
                                </select>
                                @error('membership_level')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mt-6">
                            <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
                            <textarea name="address" id="address" rows="3"
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                      placeholder="Masukkan alamat lengkap pelanggan">{{ old('address', $customer->address) }}</textarea>
                            @error('address')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Customer Stats -->
                    <div class="mb-8">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-200">Statistik Pelanggan</h2>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label for="points" class="block text-sm font-medium text-gray-700 mb-2">Poin</label>
                                <input type="number" name="points" id="points" min="0" value="{{ old('points', $customer->points) }}"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                       placeholder="0">
                                @error('points')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label for="total_spent" class="block text-sm font-medium text-gray-700 mb-2">Total Belanja (Rp)</label>
                                <input type="number" name="total_spent" id="total_spent" min="0" step="0.01" value="{{ old('total_spent', $customer->total_spent) }}"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                       placeholder="0">
                                @error('total_spent')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div class="flex items-center pt-6">
                                <input type="checkbox" name="is_active" id="is_active" {{ old('is_active', $customer->is_active) ? 'checked' : '' }}
                                       class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded">
                                <label for="is_active" class="ml-2 block text-sm text-gray-700">
                                    Pelanggan Aktif
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Warning -->
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                        <div class="flex">
                            <svg class="h-5 w-5 text-yellow-400 mt-0.5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                            <div class="text-sm text-yellow-700">
                                <p class="font-semibold">Perhatian:</p>
                                <p class="mt-1">Perubahan pada total belanja dan poin akan langsung mempengaruhi statistik pelanggan. Pastikan data yang dimasukkan sudah benar.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                        <a href="{{ route('admin.customers.show', $customer) }}" 
                           class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium transition-colors">
                            Batal
                        </a>
                        <button type="submit" 
                                class="bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white px-6 py-2 rounded-lg font-medium transition-all duration-200 transform hover:scale-[1.02] shadow-lg hover:shadow-xl">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Auto-calculate membership level based on total spent
        document.getElementById('total_spent').addEventListener('input', function(e) {
            const totalSpent = parseFloat(e.target.value) || 0;
            const membershipSelect = document.getElementById('membership_level');
            
            if (totalSpent >= 10000000) {
                membershipSelect.value = 'platinum';
            } else if (totalSpent >= 5000000) {
                membershipSelect.value = 'gold';
            } else if (totalSpent >= 1000000) {
                membershipSelect.value = 'silver';
            } else {
                membershipSelect.value = 'regular';
            }
        });

        // Format phone number input
        document.getElementById('phone').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.startsWith('0')) {
                e.target.value = value;
            } else {
                e.target.value = '0' + value.slice(0, 11);
            }
        });
    </script>
</body>
</html>

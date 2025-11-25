<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Transaksi Baru - Cashier</title>
    
    <!-- Fonts -->
    <link href="https://fonts.bunny.net/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 to-cyan-100 min-h-screen">
    <!-- Navigation Bar -->
    <nav class="bg-white shadow-lg border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <div class="flex items-center space-x-8">
                        <div class="flex-shrink-0 flex items-center">
                            <div class="h-10 w-10 bg-gradient-to-br from-blue-600 to-cyan-600 rounded-xl flex items-center justify-center shadow-md">
                                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                            <span class="ml-3 text-xl font-bold text-gray-900">Cashier</span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2">
                        <svg class="h-5 w-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <span class="text-sm font-semibold text-gray-700">{{ Auth::user()->name }}</span>
                    </div>
                    <a href="{{ route('cashier.dashboard') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Products Section -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-xl p-6 border border-gray-100">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Pilih Produk</h2>
                    
                    <!-- Search Bar -->
                    <div class="mb-4">
                        <input 
                            type="text" 
                            id="searchProduct" 
                            placeholder="Cari produk atau scan barcode..." 
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                    </div>

                    <!-- Products Grid -->
                    <div id="productsGrid" class="grid grid-cols-2 md:grid-cols-3 gap-4 max-h-[600px] overflow-y-auto">
                        @foreach($products as $product)
                        <div class="product-card border border-gray-200 rounded-xl p-4 hover:shadow-lg transition-shadow cursor-pointer hover:border-blue-400" 
                             data-id="{{ $product->id }}"
                             data-name="{{ $product->name }}"
                             data-price="{{ $product->price }}"
                             data-stock="{{ $product->stock }}"
                             onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }}, {{ $product->stock }})">
                            <div class="h-32 bg-gray-100 rounded-lg flex items-center justify-center mb-3 overflow-hidden">
                                @if($product->image)
                                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                @else
                                    <svg class="h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                    </svg>
                                @endif
                            </div>
                            <h3 class="font-semibold text-gray-900 text-sm mb-1 truncate" title="{{ $product->name }}">{{ $product->name }}</h3>
                            <p class="text-blue-600 font-bold text-sm">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            <p class="text-gray-500 text-xs mt-1">
                                <span class="inline-flex items-center">
                                    <svg class="h-3 w-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                    </svg>
                                    Stok: {{ $product->stock }}
                                </span>
                            </p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Cart Section -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-xl p-6 border border-gray-100 sticky top-4">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Keranjang</h2>
                    
                    <!-- Cart Items -->
                    <div id="cartItems" class="space-y-3 mb-4 max-h-[300px] overflow-y-auto">
                        <p class="text-gray-500 text-center py-8">Keranjang kosong</p>
                    </div>

                    <!-- Summary -->
                    <div class="border-t border-gray-200 pt-4 space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-semibold" id="subtotalDisplay">Rp 0</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Pajak (0%)</span>
                            <span class="font-semibold" id="taxDisplay">Rp 0</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Diskon</span>
                            <span class="font-semibold" id="discountDisplay">Rp 0</span>
                        </div>
                        <div class="flex justify-between text-lg font-bold border-t border-gray-200 pt-2">
                            <span>Total</span>
                            <span class="text-blue-600" id="totalDisplay">Rp 0</span>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="mt-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Metode Pembayaran</label>
                        <select id="paymentMethod" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500" onchange="handlePaymentMethodChange()">
                            <option value="cash">Tunai</option>
                            <option value="debit">Kartu Debit</option>
                            <option value="credit">Kartu Kredit</option>
                            <option value="qris">QRIS</option>
                        </select>
                    </div>

                    <!-- Paid Amount (for Cash only) -->
                    <div class="mt-4" id="paidAmountSection">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Jumlah Bayar</label>
                        <input 
                            type="number" 
                            id="paidAmount" 
                            placeholder="0" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                            oninput="calculateChange()"
                        >
                        <!-- Quick Amount Buttons -->
                        <div class="grid grid-cols-3 gap-2 mt-2" id="quickAmountButtons">
                            <button type="button" onclick="setQuickAmount('exact')" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg text-sm font-semibold transition-colors">Pas</button>
                            <button type="button" onclick="setQuickAmount(50000)" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg text-sm font-semibold transition-colors">50K</button>
                            <button type="button" onclick="setQuickAmount(100000)" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg text-sm font-semibold transition-colors">100K</button>
                        </div>
                    </div>

                    <!-- Change (for Cash only) -->
                    <div class="mt-4 p-3 bg-green-50 rounded-xl" id="changeSection">
                        <div class="flex justify-between">
                            <span class="text-sm font-semibold text-gray-700">Kembalian</span>
                            <span class="text-lg font-bold text-green-600" id="changeDisplay">Rp 0</span>
                        </div>
                    </div>

                    <!-- Card/QRIS Info -->
                    <div class="mt-4 p-4 bg-blue-50 rounded-xl hidden" id="digitalPaymentInfo">
                        <div class="text-center">
                            <svg class="mx-auto h-12 w-12 text-blue-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" id="cardIcon">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                            </svg>
                            <p class="text-sm font-semibold text-gray-700" id="digitalPaymentText">Siapkan kartu untuk pembayaran</p>
                            <p class="text-xs text-gray-500 mt-1">Jumlah akan otomatis sesuai total</p>
                        </div>
                    </div>

                    <!-- QRIS QR Code -->
                    <div class="mt-4 p-4 bg-gradient-to-br from-blue-50 to-cyan-50 rounded-xl hidden border-2 border-blue-200" id="qrisCodeSection">
                        <div class="text-center">
                            <p class="text-sm font-bold text-gray-800 mb-3">Scan QR Code untuk Pembayaran QRIS</p>
                            @if($qrisCode)
                                <div class="bg-white p-4 rounded-lg shadow-md inline-block border-2 border-gray-200">
                                    <img src="{{ asset($qrisCode) }}" alt="QR Code QRIS" class="w-64 h-64 object-contain mx-auto">
                                </div>
                                <p class="text-xs text-gray-600 mt-3">Silakan scan QR Code di atas menggunakan aplikasi pembayaran digital Anda</p>
                                <div class="mt-3 p-2 bg-blue-100 rounded-lg">
                                    <p class="text-sm font-semibold text-blue-800">Total: <span id="qrisTotalDisplay">Rp 0</span></p>
                                </div>
                            @else
                                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                    <svg class="mx-auto h-12 w-12 text-yellow-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                    </svg>
                                    <p class="text-sm font-semibold text-yellow-800">QR Code QRIS belum diatur</p>
                                    <p class="text-xs text-yellow-700 mt-1">Hubungi admin untuk mengatur QR Code QRIS</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-6 space-y-2">
                        <button 
                            onclick="processPayment()" 
                            class="w-full bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-700 hover:to-cyan-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-200 transform hover:scale-[1.02] shadow-lg"
                        >
                            Proses Pembayaran
                        </button>
                        <button 
                            onclick="clearCart()" 
                            class="w-full bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-xl font-semibold transition-colors"
                        >
                            Bersihkan Keranjang
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let cart = [];
        let subtotal = 0;
        let tax = 0;
        let discount = 0;
        let total = 0;

        // Add product to cart
        function addToCart(id, name, price, stock) {
            const existingItem = cart.find(item => item.product_id === id);
            
            if (existingItem) {
                if (existingItem.quantity < stock) {
                    existingItem.quantity++;
                } else {
                    alert('Stok tidak mencukupi!');
                    return;
                }
            } else {
                cart.push({
                    product_id: id,
                    name: name,
                    price: parseFloat(price),
                    quantity: 1,
                    stock: stock
                });
            }
            
            updateCart();
        }

        // Remove item from cart
        function removeFromCart(id) {
            cart = cart.filter(item => item.product_id !== id);
            updateCart();
        }

        // Update quantity
        function updateQuantity(id, change) {
            const item = cart.find(item => item.product_id === id);
            if (item) {
                item.quantity += change;
                if (item.quantity <= 0) {
                    removeFromCart(id);
                } else if (item.quantity > item.stock) {
                    item.quantity = item.stock;
                    alert('Stok tidak mencukupi!');
                }
                updateCart();
            }
        }

        // Update cart display
        function updateCart() {
            const cartItemsDiv = document.getElementById('cartItems');
            
            if (cart.length === 0) {
                cartItemsDiv.innerHTML = '<p class="text-gray-500 text-center py-8">Keranjang kosong</p>';
            } else {
                cartItemsDiv.innerHTML = cart.map(item => `
                    <div class="border border-gray-200 rounded-lg p-3">
                        <div class="flex justify-between items-start mb-2">
                            <h4 class="font-semibold text-sm text-gray-900">${item.name}</h4>
                            <button onclick="removeFromCart(${item.product_id})" class="text-red-500 hover:text-red-700">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                        <p class="text-xs text-gray-600 mb-2">Rp ${item.price.toLocaleString('id-ID')}</p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <button onclick="updateQuantity(${item.product_id}, -1)" class="bg-gray-200 hover:bg-gray-300 rounded px-2 py-1 text-sm">-</button>
                                <span class="text-sm font-semibold">${item.quantity}</span>
                                <button onclick="updateQuantity(${item.product_id}, 1)" class="bg-gray-200 hover:bg-gray-300 rounded px-2 py-1 text-sm">+</button>
                            </div>
                            <span class="text-sm font-bold text-blue-600">Rp ${(item.price * item.quantity).toLocaleString('id-ID')}</span>
                        </div>
                    </div>
                `).join('');
            }
            
            calculateTotals();
        }

        // Calculate totals
        function calculateTotals() {
            subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            tax = 0; // You can add tax calculation here
            discount = 0; // You can add discount calculation here
            total = subtotal + tax - discount;
            
            document.getElementById('subtotalDisplay').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
            document.getElementById('taxDisplay').textContent = 'Rp ' + tax.toLocaleString('id-ID');
            document.getElementById('discountDisplay').textContent = 'Rp ' + discount.toLocaleString('id-ID');
            document.getElementById('totalDisplay').textContent = 'Rp ' + total.toLocaleString('id-ID');
            
            // Update QRIS total display if QRIS is selected
            const paymentMethod = document.getElementById('paymentMethod').value;
            if (paymentMethod === 'qris') {
                document.getElementById('qrisTotalDisplay').textContent = 'Rp ' + total.toLocaleString('id-ID');
                document.getElementById('paidAmount').value = total;
            }
            
            calculateChange();
        }

        // Set quick amount for cash payment
        function setQuickAmount(amount) {
            const paidAmountInput = document.getElementById('paidAmount');
            
            if (amount === 'exact') {
                paidAmountInput.value = total;
            } else {
                // Find the nearest round number
                const roundedAmount = Math.ceil(total / amount) * amount;
                paidAmountInput.value = roundedAmount;
            }
            
            calculateChange();
        }

        // Handle payment method change
        function handlePaymentMethodChange() {
            const paymentMethod = document.getElementById('paymentMethod').value;
            const paidAmountSection = document.getElementById('paidAmountSection');
            const changeSection = document.getElementById('changeSection');
            const digitalPaymentInfo = document.getElementById('digitalPaymentInfo');
            const digitalPaymentText = document.getElementById('digitalPaymentText');
            const qrisCodeSection = document.getElementById('qrisCodeSection');
            
            // Reset paid amount
            document.getElementById('paidAmount').value = '';
            
            if (paymentMethod === 'cash') {
                // Show cash payment fields
                paidAmountSection.classList.remove('hidden');
                changeSection.classList.remove('hidden');
                digitalPaymentInfo.classList.add('hidden');
                qrisCodeSection.classList.add('hidden');
            } else if (paymentMethod === 'qris') {
                // Show QRIS QR Code section
                paidAmountSection.classList.add('hidden');
                changeSection.classList.add('hidden');
                digitalPaymentInfo.classList.add('hidden');
                qrisCodeSection.classList.remove('hidden');
                
                // Update QRIS total display
                document.getElementById('qrisTotalDisplay').textContent = 'Rp ' + total.toLocaleString('id-ID');
                
                // Auto-set paid amount to total for QRIS
                document.getElementById('paidAmount').value = total;
            } else {
                // Hide cash payment fields, show digital payment info for debit/credit
                paidAmountSection.classList.add('hidden');
                changeSection.classList.add('hidden');
                digitalPaymentInfo.classList.remove('hidden');
                qrisCodeSection.classList.add('hidden');
                
                // Update text based on payment method
                if (paymentMethod === 'debit') {
                    digitalPaymentText.textContent = 'Siapkan Kartu Debit untuk pembayaran';
                } else if (paymentMethod === 'credit') {
                    digitalPaymentText.textContent = 'Siapkan Kartu Kredit untuk pembayaran';
                }
                
                // Auto-set paid amount to total for digital payments
                document.getElementById('paidAmount').value = total;
            }
            
            calculateChange();
        }

        // Calculate change
        function calculateChange() {
            const paid = parseFloat(document.getElementById('paidAmount').value) || 0;
            const change = paid - total;
            document.getElementById('changeDisplay').textContent = 'Rp ' + Math.max(0, change).toLocaleString('id-ID');
        }

        // Clear cart
        function clearCart() {
            if (confirm('Yakin ingin mengosongkan keranjang?')) {
                cart = [];
                updateCart();
                document.getElementById('paidAmount').value = '';
            }
        }

        // Process payment
        function processPayment() {
            if (cart.length === 0) {
                alert('Keranjang masih kosong!');
                return;
            }
            
            const paymentMethod = document.getElementById('paymentMethod').value;
            let paid = 0;
            let change = 0;
            
            // Validasi berdasarkan metode pembayaran
            if (paymentMethod === 'cash') {
                // Untuk tunai, cek jumlah bayar
                paid = parseFloat(document.getElementById('paidAmount').value) || 0;
                
                if (paid < total) {
                    alert('Jumlah bayar kurang! Minimal: Rp ' + total.toLocaleString('id-ID'));
                    return;
                }
                
                change = paid - total;
                
                // Konfirmasi kembalian
                if (!confirm(`Jumlah bayar: Rp ${paid.toLocaleString('id-ID')}\nKembalian: Rp ${change.toLocaleString('id-ID')}\n\nLanjutkan transaksi?`)) {
                    return;
                }
                
            } else if (paymentMethod === 'debit' || paymentMethod === 'credit') {
                // Untuk kartu debit/kredit, jumlah bayar = total (tidak ada kembalian)
                paid = total;
                change = 0;
                
                const cardType = paymentMethod === 'debit' ? 'Debit' : 'Kredit';
                
                // Konfirmasi pembayaran kartu
                if (!confirm(`Pembayaran dengan Kartu ${cardType}\nTotal: Rp ${total.toLocaleString('id-ID')}\n\nPastikan kartu sudah siap dan lanjutkan transaksi?`)) {
                    return;
                }
                
                // Simulasi proses kartu
                alert('Silakan gesek/tap kartu pada mesin EDC...');
                
            } else if (paymentMethod === 'qris') {
                // Untuk QRIS, jumlah bayar = total (tidak ada kembalian)
                paid = total;
                change = 0;
                
                // Konfirmasi pembayaran QRIS
                if (!confirm(`Pembayaran dengan QRIS\nTotal: Rp ${total.toLocaleString('id-ID')}\n\nPastikan pelanggan sudah scan QR Code dan lanjutkan transaksi?`)) {
                    return;
                }
                
                // Simulasi proses QRIS
                alert('Menunggu konfirmasi pembayaran QRIS...');
            }
            
            // Disable button untuk mencegah double submit
            const buttons = document.querySelectorAll('button');
            const processButton = Array.from(buttons).find(btn => btn.textContent.includes('Proses Pembayaran'));
            if (processButton) {
                processButton.disabled = true;
                processButton.textContent = 'Memproses...';
            }
            
            const data = {
                items: cart.map(item => ({
                    product_id: item.product_id,
                    quantity: item.quantity,
                    price: item.price
                })),
                subtotal: subtotal,
                tax: tax,
                discount: discount,
                total: total,
                paid: paid,
                change: change,
                payment_method: paymentMethod
            };
            
            // Send to server
            fetch('{{ route("cashier.sales.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    // Pesan sukses berbeda berdasarkan metode pembayaran
                    let successMessage = 'Transaksi berhasil!\n';
                    successMessage += 'Invoice: ' + result.invoice_number + '\n';
                    
                    if (paymentMethod === 'cash') {
                        successMessage += 'Kembalian: Rp ' + change.toLocaleString('id-ID');
                    } else if (paymentMethod === 'debit' || paymentMethod === 'credit') {
                        successMessage += 'Pembayaran kartu berhasil!';
                    } else if (paymentMethod === 'qris') {
                        successMessage += 'Pembayaran QRIS berhasil!';
                    }
                    
                    alert(successMessage);
                    
                    // Redirect atau print struk
                    if (confirm('Cetak struk?')) {
                        window.open('{{ url("cashier/sales") }}/' + result.sale_id + '/print', '_blank');
                    }
                    
                    window.location.href = '{{ route("cashier.dashboard") }}';
                } else {
                    alert('Transaksi gagal: ' + result.message);
                    if (processButton) {
                        processButton.disabled = false;
                        processButton.textContent = 'Proses Pembayaran';
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat memproses transaksi');
                if (processButton) {
                    processButton.disabled = false;
                    processButton.textContent = 'Proses Pembayaran';
                }
            });
        }

        // Search products
        document.getElementById('searchProduct').addEventListener('input', function(e) {
            const search = e.target.value.toLowerCase();
            const products = document.querySelectorAll('.product-card');
            
            products.forEach(product => {
                const name = product.dataset.name.toLowerCase();
                if (name.includes(search)) {
                    product.style.display = 'block';
                } else {
                    product.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>

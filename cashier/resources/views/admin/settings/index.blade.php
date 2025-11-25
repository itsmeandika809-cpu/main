<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Sistem</title>
    <link href="https://fonts.bunny.net/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-indigo-50 to-blue-100 min-h-screen">
    <nav class="bg-white shadow-lg border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center space-x-8">
                    <span class="text-xl font-bold">Cashier Admin</span>
                    <nav class="hidden md:flex space-x-4">
                        <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100">Dashboard</a>
                        <a href="{{ route('admin.settings.index') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-indigo-600 bg-indigo-50">Pengaturan</a>
                        <a href="{{ route('admin.index') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100">Menu Admin</a>
                    </nav>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm font-semibold">{{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">@csrf<button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">Keluar</button></form>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-5xl mx-auto px-4 py-8">
        <div class="bg-white rounded-2xl shadow-xl p-6 mb-6">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Pengaturan Sistem</h1>
            <p class="text-gray-600">Konfigurasi sistem cashier</p>
        </div>

        @if (session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-lg mb-6"><p class="text-sm text-green-700">{{ session('success') }}</p></div>
        @endif

        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg mb-6">
                <p class="text-sm text-red-700 font-semibold mb-2">Error:</p>
                <ul class="text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($settings->count() > 0)
            <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @foreach($settings as $group => $groupSettings)
                <div class="bg-white rounded-2xl shadow-xl p-6 mb-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4 capitalize">{{ str_replace('_', ' ', $group) }}</h2>
                    <div class="space-y-4">
                        @foreach($groupSettings as $setting)
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">{{ ucfirst(str_replace('_', ' ', $setting->key)) }}</label>
                            @if($setting->description)
                                <p class="text-xs text-gray-500 mb-2">{{ $setting->description }}</p>
                            @endif
                            
                            @if($setting->type === 'boolean')
                                <select name="settings[{{ $setting->key }}]" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                    <option value="1" {{ $setting->value == '1' ? 'selected' : '' }}>Ya</option>
                                    <option value="0" {{ $setting->value == '0' ? 'selected' : '' }}>Tidak</option>
                                </select>
                            @elseif($setting->type === 'number')
                                <input type="number" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            @elseif($setting->type === 'image')
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">QRIS Image</label>
                                        @if($setting->value && file_exists(public_path($setting->value)))
                                            <div class="mb-4 p-4 bg-gray-50 rounded-lg">
                                                <img src="{{ asset($setting->value) }}" alt="Current QRIS" class="max-w-xs rounded-lg shadow-sm border border-gray-200">
                                                <p class="text-xs text-gray-500 mt-2">Current: {{ basename($setting->value) }}</p>
                                            </div>
                                        @endif
                                             <input type="file" name="qris_image" accept="image/jpeg,image/png,image/jpg,image/webp" 
                                                 class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-colors">
                                             <!-- Ensure settings array contains this key so backend validation passes -->
                                             <input type="hidden" name="settings[{{ $setting->key }}]" value="{{ $setting->value ?? '' }}">
                                        <p class="text-xs text-gray-500 mt-1">JPG, PNG, WebP (Max: 2MB)</p>
                                    </div>
                                    
                                    <p class="text-xs text-gray-600 bg-gray-50 p-3 rounded-lg">
                                        <strong>Info:</strong> QR Code ini akan ditampilkan saat pelanggan memilih metode pembayaran QRIS di aplikasi cashier.
                                    </p>
                                </div>
                            @else
                                <input type="text" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
                
                <div class="bg-white rounded-2xl shadow-xl p-6">
                    <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white px-6 py-3 rounded-xl font-semibold">Simpan Pengaturan</button>
                </div>
            </form>
        @else
            <div class="bg-white rounded-2xl shadow-xl p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada pengaturan</h3>
                <p class="mt-1 text-sm text-gray-500">Pengaturan sistem akan muncul di sini</p>
            </div>
        @endif
    </div>

    <script>
        function handleFileSelect(input, key) {
            const file = input.files[0];
            const fileName = document.getElementById('fileName-' + key);
            
            if (file) {
                // Display file name
                fileName.textContent = '✓ ' + file.name + ' (' + (file.size / 1024).toFixed(2) + ' KB)';
            } else {
                fileName.textContent = '';
            }
        }

        // Setup drag and drop for each image field
        document.querySelectorAll('[id^="dropZone-"]').forEach(dropZone => {
            const key = dropZone.id.replace('dropZone-', '');
            const fileInput = document.getElementById('fileInput-' + key);

            dropZone.addEventListener('click', () => fileInput.click());

            dropZone.addEventListener('dragover', (e) => {
                e.preventDefault();
                dropZone.classList.add('border-blue-400', 'bg-blue-50');
            });

            dropZone.addEventListener('dragleave', () => {
                dropZone.classList.remove('border-blue-400', 'bg-blue-50');
            });

            dropZone.addEventListener('drop', (e) => {
                e.preventDefault();
                dropZone.classList.remove('border-blue-400', 'bg-blue-50');
                
                const files = e.dataTransfer.files;
                if (files.length > 0 && files[0].type.startsWith('image/')) {
                    fileInput.files = files;
                    handleFileSelect(fileInput, key);
                } else {
                    alert('Silakan drop file gambar yang valid!');
                }
            });

            // Optional: Show preview on file select
            fileInput.addEventListener('change', (e) => {
                if (e.target.files[0]) {
                    const reader = new FileReader();
                    reader.onload = (event) => {
                        // Bisa tambah preview di sini jika diperlukan
                        console.log('File dipilih:', e.target.files[0].name);
                    };
                    reader.readAsDataURL(e.target.files[0]);
                }
            });
        });
    </script>
</body>
</html>

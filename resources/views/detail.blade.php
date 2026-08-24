<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top Up {{ $category->name }} - ZAC Topup</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white font-sans antialiased">

    <!-- Navbar -->
    <nav class="bg-gray-800 p-4 shadow-lg border-b border-gray-700">
        <div class="container mx-auto flex justify-between items-center max-w-4xl">
            <a href="/" class="text-2xl font-bold text-blue-500 tracking-wider">ZAC <span class="text-white">TOPUP</span></a>
            <a href="/" class="text-sm text-gray-400 hover:text-white">← Kembali</a>
        </div>
    </nav>

    <div class="container mx-auto p-4 mt-6 max-w-4xl">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <!-- Panel Kiri: Informasi Game -->
            <div class="bg-gray-800 p-6 rounded-xl border border-gray-700 h-fit">
                <div class="w-full h-40 bg-gray-700 rounded-lg flex items-center justify-center mb-4">
                    <span class="text-gray-400 font-semibold">{{ $category->name }}</span>
                </div>
                <h1 class="text-2xl font-bold mb-2">{{ $category->name }}</h1>
                <p class="text-gray-400 text-sm">Top-up instan dan otomatis 24 jam. Masukkan data akun dan pilih nominal yang diinginkan.</p>
            </div>

            <!-- Panel Kanan: Form Transaksi -->
            <div class="md:col-span-2 space-y-6">
                
                <form action="{{ route('checkout.process') }}" method="POST">
                    @csrf
                    
                    <!-- Pesan Error Validasi Jika Ada yang Terlewat -->
                    @if ($errors->any())
                        <div class="bg-red-500/20 border border-red-500 text-red-200 p-4 rounded-lg mb-6 text-sm">
                            <ul class="list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- 1. Input ID Game -->
                    <div class="bg-gray-800 p-6 rounded-xl border border-gray-700 mb-6">
                        <h2 class="text-lg font-bold mb-4 flex items-center">
                            <span class="bg-blue-600 text-white w-7 h-7 rounded-full inline-flex items-center justify-center text-sm mr-2">1</span>
                            Masukkan Data Akun
                        </h2>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs text-gray-400 mb-1">User ID / Player ID</label>
                                <input type="text" name="player_id" required placeholder="Contoh: 12345678" class="w-full bg-gray-900 border border-gray-700 rounded-lg p-3 text-sm focus:outline-none focus:border-blue-500 text-white">
                            </div>
                            <div>
                                <label class="block text-xs text-gray-400 mb-1">Zone / Server ID (Jika ada)</label>
                                <input type="text" name="zone_id" placeholder="Contoh: 1234" class="w-full bg-gray-900 border border-gray-700 rounded-lg p-3 text-sm focus:outline-none focus:border-blue-500 text-white">
                            </div>
                        </div>
                    </div>

                    <!-- 2. Pilih Nominal / Produk -->
                    <div class="bg-gray-800 p-6 rounded-xl border border-gray-700 mb-6">
                        <h2 class="text-lg font-bold mb-4 flex items-center">
                            <span class="bg-blue-600 text-white w-7 h-7 rounded-full inline-flex items-center justify-center text-sm mr-2">2</span>
                            Pilih Nominal Top Up
                        </h2>
                        <div class="grid grid-cols-2 gap-3">
                            @foreach ($category->products as $product)
                            <label class="relative flex flex-col justify-between p-4 bg-gray-900 border border-gray-700 rounded-lg cursor-pointer hover:border-blue-500 has-[:checked]:border-blue-500 has-[:checked]:bg-blue-950/50 transition">
                                <input type="radio" name="product_id" value="{{ $product->id }}" class="sr-only">
                                <div>
                                    <span class="font-semibold text-sm block mb-1 text-white">{{ $product->name }}</span>
                                </div>
                                <span class="text-blue-400 font-bold text-sm">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- 3. Nomor WA & Checkout -->
                    <div class="bg-gray-800 p-6 rounded-xl border border-gray-700">
                        <h2 class="text-lg font-bold mb-4 flex items-center">
                            <span class="bg-blue-600 text-white w-7 h-7 rounded-full inline-flex items-center justify-center text-sm mr-2">3</span>
                            Nomor WhatsApp
                        </h2>
                        <div class="mb-4">
                            <input type="text" name="whatsapp_number" required placeholder="08xxxxxxxxxx" class="w-full bg-gray-900 border border-gray-700 rounded-lg p-3 text-sm focus:outline-none focus:border-blue-500 text-white">
                            <span class="text-xs text-gray-500 mt-1 block">*Bukti transaksi akan dikirim via WhatsApp</span>
                        </div>
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 font-bold py-3 rounded-lg transition text-center text-white cursor-pointer">
                            Beli Sekarang
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>

</body>
</html>
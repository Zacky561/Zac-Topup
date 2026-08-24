<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZAC Topup - Beranda</title>
    <!-- Memanggil Tailwind CSS via CDN untuk proses development cepat -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white font-sans antialiased">
    
    <!-- Navbar / Header -->
    <nav class="bg-gray-800 p-4 shadow-lg border-b border-gray-700">
        <div class="container mx-auto flex justify-between items-center max-w-5xl">
            <a href="/" class="text-2xl font-bold text-blue-500 tracking-wider">ZAC <span class="text-white">TOPUP</span></a>
            <div>
                <a href="#" class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-md text-sm font-semibold transition">Masuk</a>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <div class="container mx-auto p-4 mt-8 max-w-5xl">
        <h1 class="text-xl font-bold mb-6 border-l-4 border-blue-500 pl-3">Pilih Game Favoritmu</h1>
        
        <!-- Grid layout untuk menampilkan kategori game -->
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
            
            <!-- Looping data dari HomeController -->
            @foreach ($categories as $category)
            <a href="/game/{{ $category->slug }}" class="bg-gray-800 rounded-xl overflow-hidden shadow-lg hover:ring-2 hover:ring-blue-500 transition duration-300 transform hover:-translate-y-1">
                
                <!-- Kotak gambar (sementara pakai warna solid karena belum ada foto) -->
                <div class="h-36 bg-gray-700 flex flex-col items-center justify-center">
                    <svg class="w-10 h-10 text-gray-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span class="text-gray-400 text-xs">Thumbnail</span>
                </div>
                
                <!-- Nama Game -->
                <div class="p-3 text-center bg-gray-800">
                    <h2 class="text-sm font-semibold truncate">{{ $category->name }}</h2>
                </div>
            </a>
            @endforeach

        </div>
    </div>

</body>
</html>
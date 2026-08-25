<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - ZAC Topup</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white font-sans antialiased">

    <nav class="bg-gray-800 p-4 shadow-lg border-b border-gray-700">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold text-blue-500 tracking-wider">ZAC <span class="text-white">ADMIN</span></h1>
            <a href="/" class="text-sm text-gray-400 hover:text-white" target="_blank">Lihat Website →</a>
        </div>
    </nav>

    <div class="container mx-auto p-4 mt-6">
        <h2 class="text-2xl font-bold mb-6 border-l-4 border-blue-500 pl-3">Daftar Transaksi</h2>

        <div class="bg-gray-800 rounded-xl overflow-hidden border border-gray-700 shadow-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-400">
                    <thead class="text-xs text-gray-300 uppercase bg-gray-700">
                        <tr>
                            <th class="px-6 py-4">Invoice & Waktu</th>
                            <th class="px-6 py-4">Game & Item</th>
                            <th class="px-6 py-4">Data Player & WA</th>
                            <th class="px-6 py-4">Total Harga</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transaction as $trx)
                        <tr class="border-b border-gray-700 hover:bg-gray-700/50 transition">
                            <td class="px-6 py-4">
                                <span class="font-bold text-white block">{{ $trx->invoice_number }}</span>
                                <span class="text-xs">{{ $trx->created_at->format('d M Y H:i') }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-blue-400 block">{{ $trx->product->category->name }}</span>
                                {{ $trx->product->name }}
                            </td>
                            <td class="px-6 py-4">
                                ID: <span class="text-white">{{ $trx->player_id }}</span> {{ $trx->zone_id ? '('.$trx->zone_id.')' : '' }}<br>
                                WA: {{ $trx->whatsapp_number }}
                            </td>
                            <td class="px-6 py-4 font-bold text-white">
                                Rp {{ number_format($trx->amount, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4">
                                @if($trx->status == 'pending')
                                    <span class="bg-yellow-500/20 text-yellow-500 px-2 py-1 rounded text-xs font-bold uppercase">Pending</span>
                                @elseif($trx->status == 'paid')
                                    <span class="bg-green-500/20 text-green-500 px-2 py-1 rounded text-xs font-bold uppercase">paid</span>
                                @else
                                    <span class="bg-red-500/20 text-red-500 px-2 py-1 rounded text-xs font-bold uppercase">Gagal</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 flex gap-2">
                                <!-- Tombol Sukses -->
                                <form action="{{ route('admin.updateStatus', $trx->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="success">
                                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-xs font-bold transition">paid</button>
                                </form>
                                
                                <!-- Tombol Gagal -->
                                <form action="{{ route('admin.updateStatus', $trx->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="failed">
                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs font-bold transition">Gagal</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>
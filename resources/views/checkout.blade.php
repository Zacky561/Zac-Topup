<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $transaction->invoice_number }} - ZAC Topup</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white font-sans">

    <div class="container mx-auto p-4 mt-10 max-w-xl">
        <div class="bg-gray-800 rounded-xl p-6 border border-gray-700 shadow-xl">
            <div class="text-center pb-6 border-b border-gray-700 mb-6">
                <span class="bg-yellow-500/20 text-yellow-500 text-xs px-3 py-1 rounded-full font-bold uppercase tracking-wider">
                    {{ strtoupper($transaction->status) }}
                </span>
                <h1 class="text-2xl font-bold mt-3">Invoice {{ $transaction->invoice_number }}</h1>
                <p class="text-xs text-gray-400 mt-1">Harap selesaikan pembayaran sesuai total harga.</p>
            </div>

            <!-- Detail Transaksi -->
            <div class="space-y-3 text-sm mb-6">
                <div class="flex justify-between text-gray-400">
                    <span>Game:</span>
                    <span class="text-white font-semibold">{{ $transaction->product->category->name }}</span>
                </div>
                <div class="flex justify-between text-gray-400">
                    <span>Item:</span>
                    <span class="text-white font-semibold">{{ $transaction->product->name }}</span>
                </div>
                <div class="flex justify-between text-gray-400">
                    <span>Player ID:</span>
                    <span class="text-white font-semibold">{{ $transaction->player_id }} {{ $transaction->zone_id ? '('.$transaction->zone_id.')' : '' }}</span>
                </div>
                <div class="flex justify-between text-gray-400">
                    <span>No. WhatsApp:</span>
                    <span class="text-white font-semibold">{{ $transaction->whatsapp_number }}</span>
                </div>
                <div class="flex justify-between text-gray-400 border-t border-gray-700 pt-3">
                    <span class="font-bold text-white">Total Tagihan:</span>
                    <span class="text-blue-400 font-extrabold text-lg">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</span>
                </div>
            </div>

            <a href="/" class="block w-full bg-blue-600 hover:bg-blue-700 text-center font-bold py-3 rounded-lg transition">
                Kembali ke Beranda
            </a>
        </div>
    </div>

</body>
</html>
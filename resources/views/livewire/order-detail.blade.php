<div class="max-w-5xl mx-auto px-4 py-10">

    <!-- BACK -->
    <a href="{{ route('orders.index') }}"
       class="inline-flex items-center gap-1 text-sm text-pink-600 hover:underline">
        ← Kembali ke riwayat
    </a>

    <!-- HEADER -->
    <div class="mt-4 bg-white shadow rounded-2xl p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-pink-600">
                    Order {{ $order->order_code }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    {{ $order->created_at->format('d M Y H:i') }}
                </p>
            </div>

            <span class="w-fit px-4 py-1.5 rounded-full text-sm font-semibold
                @if($order->status === 'paid') bg-green-100 text-green-700
                @elseif($order->status === 'pending') bg-yellow-100 text-yellow-700
                @elseif($order->status === 'failed') bg-red-100 text-red-700
                @else bg-gray-200 text-gray-700
                @endif">
                {{ ucfirst($order->status) }}
            </span>

        </div>
    </div>

    <!-- ================= MOBILE ITEMS ================= -->
    <div class="mt-6 space-y-4 md:hidden">
        @foreach($order->items as $item)
            <div class="bg-white rounded-2xl shadow p-4 space-y-3">

                <p class="font-semibold text-pink-700">
                    {{ $item->flower->name ?? 'Produk dihapus' }}
                </p>

                <div class="flex justify-between text-sm text-gray-600">
                    <span>Harga</span>
                    <span>Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                </div>

                <div class="flex justify-between text-sm text-gray-600">
                    <span>Qty</span>
                    <span>{{ $item->quantity }}</span>
                </div>

                <div class="flex justify-between font-semibold border-t pt-2">
                    <span>Subtotal</span>
                    <span class="text-pink-600">
                        Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        @endforeach
    </div>

    <!-- ================= DESKTOP TABLE ================= -->
    <div class="hidden md:block mt-6 bg-white rounded-2xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-pink-50 text-pink-700">
                <tr>
                    <th class="text-left p-4">Produk</th>
                    <th class="text-center p-4">Qty</th>
                    <th class="text-right p-4">Harga</th>
                    <th class="text-right p-4">Subtotal</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @foreach($order->items as $item)
                    <tr class="hover:bg-pink-50/40 transition">
                        <td class="p-4">
                            {{ $item->flower->name ?? 'Produk dihapus' }}
                        </td>
                        <td class="p-4 text-center">
                            {{ $item->quantity }}
                        </td>
                        <td class="p-4 text-right">
                            Rp {{ number_format($item->price, 0, ',', '.') }}
                        </td>
                        <td class="p-4 text-right font-semibold">
                            Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- TOTAL -->
    <div class="mt-6 bg-pink-50 border border-pink-200 rounded-2xl p-5 flex justify-between items-center">
        <span class="text-lg font-bold text-gray-700">
            Total Bayar
        </span>
        <span class="text-2xl font-bold text-pink-600">
            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
        </span>
    </div>

</div>

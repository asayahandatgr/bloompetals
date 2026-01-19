<div class="max-w-6xl mx-auto px-4 py-10">

    <!-- TITLE -->
    <div class="mb-8 text-center">
        <h1 class="text-2xl sm:text-3xl font-bold text-pink-600">
            Riwayat Transaksi
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            Semua pembelian yang pernah kamu lakukan
        </p>
    </div>

    @if($orders->isEmpty())
        <div class="bg-white rounded-2xl shadow p-6 text-center text-gray-500">
            Kamu belum memiliki transaksi.
        </div>
    @else

        <!-- ================= MOBILE VIEW ================= -->
        <div class="space-y-4 md:hidden">
            @foreach($orders as $order)

                @php
                    $orderUrl = $order->status === 'pending'
                        ? route('payment', $order->id)
                        : route('orders.show', $order->id);
                @endphp

                <div
                    onclick="window.location='{{ $orderUrl }}'"
                    class="bg-white rounded-2xl shadow p-4 space-y-3 cursor-pointer hover:bg-pink-50 transition"
                >

                    <div class="flex justify-between items-start">
                        <div>
                            <p class="font-semibold text-pink-600">
                                {{ $order->order_code }}
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ $order->created_at->format('d M Y') }}
                            </p>
                        </div>

                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            @if($order->status === 'paid') bg-green-100 text-green-700
                            @elseif($order->status === 'pending') bg-yellow-100 text-yellow-700
                            @elseif($order->status === 'failed') bg-red-100 text-red-700
                            @else bg-gray-200 text-gray-700
                            @endif">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>

                    <div class="flex justify-between items-center pt-3 border-t">
                        <p class="font-bold text-pink-600">
                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </p>

                        <span class="text-sm font-semibold
                            {{ $order->status === 'pending'
                                ? 'text-yellow-600'
                                : 'text-pink-600'
                            }}">
                            {{ $order->status === 'pending'
                                ? 'Lanjutkan Pembayaran →'
                                : 'Lihat Detail →'
                            }}
                        </span>
                    </div>
                </div>

            @endforeach
        </div>

        <!-- ================= DESKTOP VIEW ================= -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full bg-white rounded-2xl shadow overflow-hidden">
                <thead class="bg-pink-50 text-pink-700 text-sm">
                    <tr>
                        <th class="p-4 text-left">Order Code</th>
                        <th class="p-4 text-center">Tanggal</th>
                        <th class="p-4 text-center">Status</th>
                        <th class="p-4 text-right">Total</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @foreach($orders as $order)

                        @php
                            $orderUrl = $order->status === 'pending'
                                ? route('payment', $order->id)
                                : route('orders.show', $order->id);
                        @endphp

                        <tr class="hover:bg-pink-50/40 transition">
                            <td class="p-4 font-medium">
                                {{ $order->order_code }}
                            </td>

                            <td class="p-4 text-sm text-gray-600 text-center">
                                {{ $order->created_at->format('d M Y') }}
                            </td>

                            <td class="p-4 text-center">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    @if($order->status === 'paid') bg-green-100 text-green-700
                                    @elseif($order->status === 'pending') bg-yellow-100 text-yellow-700
                                    @elseif($order->status === 'failed') bg-red-100 text-red-700
                                    @else bg-gray-200 text-gray-700
                                    @endif">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>

                            <td class="p-4 text-right font-semibold">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </td>

                            <td class="p-4 text-center">
                                <a
                                    href="{{ $orderUrl }}"
                                    class="font-semibold
                                        {{ $order->status === 'pending'
                                            ? 'text-yellow-600'
                                            : 'text-pink-600'
                                        }}
                                        hover:underline"
                                >
                                    {{ $order->status === 'pending' ? 'Bayar' : 'Detail' }}
                                </a>
                            </td>
                        </tr>

                    @endforeach
                </tbody>
            </table>
        </div>

    @endif
</div>

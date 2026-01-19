<div class="px-4 pb-32 max-w-3xl mx-auto w-full">

    <!-- HEADER -->
    <div class="bg-white rounded-2xl shadow p-5 mb-6 text-center">
        <h2 class="text-xl md:text-2xl font-bold text-pink-600">
            Pembayaran
        </h2>
        <p class="text-sm text-gray-500 mt-1">
            Order #{{ $order->order_code }}
        </p>
    </div>

    <!-- STATUS -->
    <div class="bg-pink-50 border border-pink-200 rounded-2xl p-4 mb-6 flex items-center justify-between">
        <div>
            <p class="text-sm text-gray-500">Status Pembayaran</p>
            <p class="font-bold capitalize
                {{ $order->status === 'paid' ? 'text-green-600' : 'text-orange-500' }}">
                {{ $order->status === 'paid' ? 'Sudah Dibayar' : 'Menunggu Pembayaran' }}
            </p>
        </div>

        <div class="text-3xl">
            @if($order->status === 'paid')
                ✅
            @else
                ⏳
            @endif
        </div>
    </div>

    <!-- SUMMARY -->
    <div class="bg-white rounded-2xl shadow p-5 space-y-4">

        <div class="flex justify-between text-sm text-gray-600">
            <span>Total Pembelian</span>
            <span>{{ $order->items->sum('quantity') }} item</span>
        </div>

        <div class="flex justify-between text-sm text-gray-600">
            <span>Subtotal</span>
            <span>Rp {{ number_format($order->total_amount) }}</span>
        </div>

        <div class="border-t pt-4 flex justify-between font-bold text-lg text-pink-600">
            <span>Total Bayar</span>
            <span>Rp {{ number_format($order->total_amount) }}</span>
        </div>

    </div>

    <!-- PAYMENT ACTION -->
    @if ($order->status === 'pending')
        <div class="fixed bottom-0 left-0 right-0 bg-white border-t shadow-lg p-4 z-50">
            <button
                wire:click="markAsPaid"
                wire:loading.attr="disabled"
                wire:target="markAsPaid"
                class="w-full max-w-md mx-auto block
                       bg-pink-500 hover:bg-pink-600
                       text-white py-4 rounded-full
                       font-bold text-lg transition
                       disabled:opacity-50"
            >
                <span wire:loading.remove wire:target="markAsPaid">
                    Lanjutkan Pembayaran
                </span>

                <span wire:loading wire:target="markAsPaid">
                    Memproses...
                </span>
            </button>
        </div>
    @else
        <div class="mt-8 bg-green-50 border border-green-200 rounded-2xl p-5 text-center">
            <p class="text-green-600 font-bold text-lg">
                Pembayaran Berhasil
            </p>
            <p class="text-sm text-gray-500 mt-1">
                Terima kasih, pesanan kamu sedang diproses
            </p>
        </div>
    @endif

</div>

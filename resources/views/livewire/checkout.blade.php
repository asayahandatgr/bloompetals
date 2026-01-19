<div class="max-w-3xl mx-auto px-4 sm:px-6 pb-44">

    <!-- TITLE -->
    <div class="bg-white rounded-2xl shadow p-5 mb-6 text-center">
        <h2 class="text-xl sm:text-2xl font-bold text-pink-600">
            Checkout
        </h2>
    </div>

    <!-- ORDER ITEMS -->
    <div class="bg-white rounded-2xl shadow divide-y">

        @foreach ($items as $item)
        <div class="flex items-center gap-4 p-4">

            <!-- IMAGE -->
            <img
                src="{{ asset($item->flower->image) }}"
                class="w-14 h-14 sm:w-16 sm:h-16 object-cover rounded-xl shrink-0"
            >

            <!-- INFO -->
            <div class="flex-1 min-w-0">
                <p class="font-semibold text-pink-700 truncate">
                    {{ $item->flower->name }}
                </p>
                <p class="text-xs text-gray-500">
                    {{ $item->quantity }} × Rp {{ number_format($item->flower->price) }}
                </p>
            </div>

            <!-- PRICE -->
            <p class="font-bold text-pink-600 text-sm sm:text-base whitespace-nowrap">
                Rp {{ number_format($item->flower->price * $item->quantity) }}
            </p>

        </div>
        @endforeach

    </div>

    <!-- SUMMARY -->
    <div class="mt-6 bg-pink-50 border border-pink-200 rounded-2xl p-4 sm:p-5 space-y-3">

        <div class="flex justify-between text-sm text-gray-600">
            <span>Total Item</span>
            <span>{{ $items->sum('quantity') }} pcs</span>
        </div>

        <div class="flex justify-between text-sm text-gray-600">
            <span>Subtotal</span>
            <span>Rp {{ number_format($total) }}</span>
        </div>

        <div class="border-t pt-3 flex justify-between font-bold text-lg text-pink-600">
            <span>Total Bayar</span>
            <span>Rp {{ number_format($total) }}</span>
        </div>

    </div>

    <!-- STICKY PAY BUTTON -->
    <div class="fixed bottom-0 left-0 right-0 bg-white border-t shadow-lg p-4 flex justify-center z-50">
        <button
            wire:click="placeOrder"
            class="w-full max-w-md bg-pink-500 hover:bg-pink-600
                   text-white py-4 rounded-full font-bold text-lg transition"
        >
            Bayar Sekarang
        </button>
    </div>

</div>

<div class="max-w-3xl mx-auto px-4 sm:px-6 pb-44">

    @foreach($items as $item)
    <div class="bg-white rounded-2xl shadow px-4 py-3 mb-4 flex items-center gap-4">

        <img src="{{ asset($item->flower->image) }}"
             class="w-20 h-20 rounded-xl object-cover shrink-0">

        <div class="flex-1 min-w-0">
            <p class="font-semibold text-pink-600 text-sm sm:text-base leading-tight truncate">
                {{ $item->flower->name }}
            </p>
            <p class="text-sm text-gray-500">
                Rp {{ number_format($item->flower->price) }}
            </p>
        </div>

        <div class="flex flex-col items-end gap-2">

            {{-- ✅ CHECKBOX FIX --}}
            <input
                type="checkbox"
                wire:model="selected.{{ $item->id }}"
                class="w-5 h-5 accent-pink-500"
            />

            <div class="flex items-center border rounded-full px-3 py-1">
                <button wire:click="decrementQty({{ $item->id }})"
                        class="w-7 h-7 flex items-center justify-center text-gray-600">
                    −
                </button>
                <span class="mx-2 font-semibold">
                    {{ $item->quantity }}
                </span>
                <button wire:click="incrementQty({{ $item->id }})"
                        class="w-7 h-7 flex items-center justify-center text-gray-600">
                    +
                </button>
            </div>

        </div>

    </div>
    @endforeach

    <div class="bg-white rounded-2xl shadow p-4 mt-6 space-y-4">
        <div class="flex justify-between text-sm text-gray-500">
            <span>Harga Semua Barang</span>
            <span>Rp {{ number_format($this->selectedTotal) }}</span>
        </div>

        <div class="border-t pt-4 flex justify-between items-center">
            <span class="text-sm">Subtotal</span>
            <span class="text-xl font-bold">
                Rp {{ number_format($this->selectedTotal) }}
            </span>
        </div>
    </div>

    <div class="fixed bottom-0 left-0 right-0 bg-white border-t shadow-lg p-4 flex justify-center z-50">
        <button
            wire:click="checkout"
            class="w-full max-w-md bg-pink-500 hover:bg-pink-600
                   text-white py-4 rounded-full font-bold text-lg transition"
            @disabled($this->selectedCount == 0)
        >
            Lanjut Ke Pembayaran
        </button>
    </div>

</div>

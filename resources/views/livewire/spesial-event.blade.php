<div class="px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">

        <section id="produk" class="pt-6 pb-24">

            {{-- ================= TITLE EVENT ================= --}}
            <h1 class="text-xl md:text-2xl font-bold text-center text-pink-600 mb-8">
                {{ $eventTitle }}
            </h1>

            {{-- ================= AUDIO ================= --}}
            <script>
                function playFlowerAudio(text) {
                    const msg = new SpeechSynthesisUtterance(text);
                    msg.lang = 'id-ID';
                    msg.rate = 0.85;
                    window.speechSynthesis.cancel();
                    window.speechSynthesis.speak(msg);
                }
            </script>

            {{-- ================= GRID ================= --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8">

                @forelse($flowers as $flower)
                <div
                    class="bg-white rounded-xl shadow
                           p-3 md:p-4
                           cursor-pointer
                           transition-all duration-300
                           hover:shadow-xl hover:-translate-y-1"
                    wire:click="openProduct({{ $flower->id }})"
                >

                    {{-- IMAGE --}}
                    <div class="relative group">

                        <span
                            class="absolute top-2 left-2 z-10
                                   bg-pink-500 text-white
                                   text-[10px] px-2 py-0.5 rounded-full">
                            Special Event
                        </span>

                        <img
                            src="{{ asset($flower->image) }}"
                            class="w-full h-32 md:h-48 object-cover rounded-lg
                                   transition-transform duration-300
                                   group-hover:scale-105"
                        >
                    </div>

                    {{-- INFO --}}
                    <div class="mt-2 md:mt-3 space-y-0.5 md:space-y-1 text-center md:text-left">

                        <p class="text-sm md:text-base font-bold text-pink-700 truncate">
                            {{ $flower->name }}
                        </p>

                        <p class="text-xs md:text-sm text-pink-600 font-semibold">
                            Rp {{ number_format($flower->price) }}
                        </p>

                        {{-- MOBILE ACTION --}}
                        <div class="flex md:hidden items-center gap-2 mt-2">

                            <button
                                onclick="event.stopPropagation(); playFlowerAudio('{{ $flower->name }}')"
                                class="w-9 h-9 bg-pink-100 text-pink-600
                                       rounded-full shadow-sm
                                       flex items-center justify-center
                                       active:scale-90 transition">
                                🔊
                            </button>

                            <button
                                wire:click.stop="openProduct({{ $flower->id }})"
                                class="flex-1 bg-pink-500 active:bg-pink-600
                                       text-white py-2 rounded-full
                                       text-xs font-semibold
                                       active:scale-[0.98] transition">
                                Detail
                            </button>
                        </div>

                        {{-- DESKTOP ACTION --}}
                        <div class="hidden md:flex gap-2 mt-3">

                            <button
                                onclick="event.stopPropagation(); playFlowerAudio('{{ $flower->name }}')"
                                class="w-[20%] bg-pink-200 hover:bg-pink-300
                                       rounded-full flex items-center justify-center
                                       text-xl transition">
                                🔊
                            </button>

                            <button
                                wire:click.stop="openProduct({{ $flower->id }})"
                                class="w-[80%] bg-pink-500 hover:bg-pink-600
                                       text-white py-2 rounded-full
                                       text-sm font-semibold transition">
                                Lihat Detail
                            </button>
                        </div>

                    </div>
                </div>
                @empty
                    <div class="col-span-full text-center text-gray-500 py-20">
                        Belum ada produk untuk event ini 🌸
                    </div>
                @endforelse

            </div>

            {{-- ================= MODAL DETAIL ================= --}}
            @if($showModal && $selectedFlower)
            <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
                <div class="bg-white rounded-2xl w-[90%] max-w-md p-5 relative">

                    {{-- <button
                        wire:click="closeModal"
                        class="absolute top-3 right-4 text-gray-400 text-xl">
                        ✕
                    </button> --}}

                    <img
                        src="{{ asset($selectedFlower->image) }}"
                        class="w-full h-56 object-cover rounded-xl"
                    >

                    <div class="mt-4 space-y-2">
                        <h2 class="text-xl text-center font-bold text-pink-600">
                            {{ $selectedFlower->name }}
                        </h2>

                        <p class="text-sm text-center text-gray-500">
                            Special Event
                        </p>

                        <p class="text-gray-700 text-sm">
                            {{ $selectedFlower->description }}
                        </p>

                        <div class="flex justify-between mt-2">
                            <span class="font-bold text-pink-600">
                                Rp {{ number_format($selectedFlower->price) }}
                            </span>
                            <span class="text-sm text-gray-500">
                                Stok {{ $selectedFlower->stock }}
                            </span>
                        </div>

                        <div class="flex justify-between items-center mt-4 px-4">

                            <button
                                onclick="playFlowerAudio(`{{ $selectedFlower->name }}. {{ $selectedFlower->description }}`)"
                                class="w-10 h-10 bg-pink-200 rounded-full
                                       flex items-center justify-center text-xl">
                                🔊
                            </button>

                            <div class="flex items-center gap-3">
                                <button wire:click="decreaseQty"
                                    class="bg-pink-200 px-4 py-2 rounded-full text-xl">−</button>

                                <span class="text-xl font-bold">{{ $qty }}</span>

                                <button wire:click="increaseQty"
                                    class="bg-pink-200 px-4 py-2 rounded-full text-xl">+</button>
                            </div>

                        </div>

                        <button
                            wire:click="confirmAdd"
                            class="w-full mt-4 bg-pink-500 text-white
                                   py-2 rounded-full font-bold">
                            Tambahkan ke Keranjang
                        </button>

                        <button
                            wire:click="closeModal"
                            class="w-full mt-3 text-sm text-gray-500 hover:underline">
                            Batal
                        </button>
                    </div>

                </div>
            </div>
            @endif

        </section>
    </div>

    {{-- ================= TOAST ================= --}}
    <div
        x-data="{ show:false, message:'' }"
        x-on:toast.window="
            message = $event.detail.message;
            show = true;
            setTimeout(() => show = false, 2500);
        "
        x-show="show"
        x-transition
        class="fixed bottom-6 md:bottom-10 left-1/2 -translate-x-1/2 z-[9999]
               w-[90%] max-w-sm"
        style="display:none"
    >
        <div
            class="bg-pink-500 text-white
                   px-5 py-3 md:px-6 md:py-4
                   rounded-full shadow-2xl
                   text-sm md:text-base font-semibold
                   text-center">
            <span x-text="message"></span>
        </div>
    </div>
</div>

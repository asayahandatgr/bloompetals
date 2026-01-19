<div class="px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">

        <section class="pt-6 pb-24">
                        {{-- ================= AUDIO ================= --}}
            <script>
                function playFlowerAudio(text) {
                    const msg = new SpeechSynthesisUtterance(text);
                    msg.lang = 'id-ID';
                    msg.rate = 0.85;
                    window.speechSynthesis.speak(msg);
                }
            </script>

            <h2 class="text-lg font-bold text-pink-600 mb-6
                       flex items-center justify-center gap-2">
                Favorit Kamu
            </h2>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8">

                @foreach($favorites as $fav)
                <div
                    class="bg-white rounded-xl shadow
                           p-3 md:p-4
                           cursor-pointer
                           transition-all duration-300
                           hover:shadow-xl hover:-translate-y-1"
                    wire:click="openProduct({{ $fav->flower->id }})"
                >

                    <!-- IMAGE -->
                    <div class="relative group">

                        <!-- REMOVE FAVORITE -->
                        <button
                            wire:click.stop="remove({{ $fav->id }})"
                            class="group absolute top-2 right-2 z-10
                                   w-9 h-9 bg-white rounded-full shadow
                                   flex items-center justify-center
                                   hover:bg-pink-100 active:scale-90 transition"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 24 24"
                                 class="w-5 h-5 fill-pink-500 transition
                                        group-hover:scale-125
                                        group-hover:drop-shadow-[0_0_6px_rgba(236,72,153,.6)]">
                                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5
                                         2 5.42 4.42 3 7.5 3
                                         9.24 3 10.91 3.81 12 5.08
                                         13.09 3.81 14.76 3 16.5 3
                                         19.58 3 22 5.42 22 8.5
                                         22 12.28 18.6 15.36 13.45 20.04
                                         L12 21.35z"/>
                            </svg>
                        </button>

                        <img
                            src="{{ asset($fav->flower->image) }}"
                            class="w-full h-32 md:h-48 object-cover rounded-lg
                                   transition-transform duration-300
                                   group-hover:scale-105"
                        >
                    </div>

                    <!-- INFO -->
                    <div class="mt-3 space-y-1 text-center md:text-left">

                        <p class="text-sm md:text-base font-bold text-pink-700 truncate">
                            {{ $fav->flower->name }}
                        </p>

                        <p class="text-xs md:text-sm text-pink-600 font-semibold">
                            Rp {{ number_format($fav->flower->price) }}
                        </p>

                        <!-- DESKTOP ACTION -->
                        <div class="hidden md:flex gap-2 mt-3">

                            <button
                                onclick="event.stopPropagation(); playFlowerAudio('{{ $fav->flower->name }}')"
                                class="w-[20%] bg-pink-200 hover:bg-pink-300
                                       rounded-full flex items-center justify-center
                                       text-xl transition">
                                🔊
                            </button>

                            <button
                                wire:click.stop="openProduct({{ $fav->flower->id }})"
                                class="w-[80%] bg-pink-500 hover:bg-pink-600
                                       text-white py-2 rounded-full
                                       text-sm font-semibold transition">
                                Lihat Detail
                            </button>

                        </div>

                    </div>

                </div>
                @endforeach

            </div>


            {{-- ================= MODAL DETAIL ================= --}}
            @if($showModal && $selectedFlower)
            <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">

                <div class="bg-white rounded-2xl w-[90%] max-w-md p-5 relative">

                    <!-- CLOSE -->
                    {{-- <button wire:click="closeModal"
                            class="absolute top-3 right-4 text-gray-400 text-xl hover:text-gray-600">
                        ✕
                    </button> --}}

                    <!-- IMAGE -->
                    <img src="{{ asset($selectedFlower->image) }}"
                         class="w-full h-56 object-cover rounded-xl">

                    <!-- INFO -->
                    <div class="mt-4 space-y-2">

                        <h2 class="text-xl text-center font-bold text-pink-600">
                            {{ $selectedFlower->name }}
                        </h2>

                        <p class="text-sm text-center text-gray-500">
                            {{ $selectedFlower->category?->name }}
                        </p>

                        <p class="text-gray-700 text-sm leading-relaxed">
                            {{ $selectedFlower->description }}
                        </p>

                        <div class="flex justify-between items-center mt-3">
                            <span class="text-lg font-bold text-pink-600">
                                Rp {{ number_format($selectedFlower->price) }}
                            </span>
                            <span class="text-sm text-gray-500">
                                Stok {{ $selectedFlower->stock }}
                            </span>
                        </div>

                        <!-- QTY + AUDIO -->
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

                        <button wire:click="confirmAdd"
                                class="w-full mt-4 bg-pink-500 hover:bg-pink-600
                                       text-white py-2 rounded-full font-bold transition">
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
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-y-6 scale-95"
    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 translate-y-0 scale-100"
    x-transition:leave-end="opacity-0 translate-y-6 scale-95"
    class="fixed bottom-6 md:bottom-10 left-1/2 -translate-x-1/2 z-[9999]
           w-[90%] max-w-sm"
    style="display:none"
>
    <div
        class="bg-pink-500 text-white
               px-5 py-3 md:px-6 md:py-4
               rounded-full shadow-2xl
               flex items-center justify-center gap-3
               text-sm md:text-base font-semibold
               text-center"
    >
        <span x-text="message"></span>
    </div>
</div>

</div>

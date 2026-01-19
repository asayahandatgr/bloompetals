{{-- FOOTER --}}
<footer class="border-t mt-20">
    <div class="max-w-7xl mx-auto px-4 py-8">

        <div class="flex flex-col md:flex-row
                    items-center justify-between
                    gap-6">

            {{-- LEFT --}}
            <div class="text-center md:text-left">
                <p class="text-sm font-semibold text-pink-600">
                    BloomPetals 🌸
                </p>
                <p class="text-xs text-gray-400 mt-1">
                    © {{ date('Y') }} · Kelompok 3
                </p>
            </div>

            {{-- CENTER --}}
            <div class="flex gap-6 text-sm text-gray-500">
                <a href="/collection" class="hover:text-pink-600 transition">
                    Collection
                </a>
                <a href="/favorite" class="hover:text-pink-600 transition">
                    Favorite
                </a>
                <a href="https://t.me/BloomPetals_bot"
   target="_blank"
   rel="noopener noreferrer" class="hover:text-pink-600 transition">
                    Help
                </a>
            </div>

            {{-- RIGHT --}}
            <div class="text-xs text-gray-400">
                Crafted with care 🌷
            </div>

        </div>

    </div>
</footer>

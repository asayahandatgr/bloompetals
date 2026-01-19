    <nav class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3
                flex items-center justify-between">

        <!-- LEFT MOBILE -->
        <button id="mobileMenuBtn" class="md:hidden text-2xl">
            ☰
        </button>

        <!-- MOBILE SIDEBAR -->
        <div id="mobileSidebar" class="fixed inset-0 z-50 hidden md:hidden">

            <!-- Overlay -->
            <div class="absolute inset-0 bg-black/40" onclick="closeMobileMenu()"></div>

            <!-- Sidebar -->
            <div class="absolute left-0 top-0 h-full w-64 bg-white shadow-xl
                        p-5 flex flex-col gap-4">

                <a href="{{ route('home') }}" class="text-lg flex items-center font-bold text-pink-600">
                    <span class="text-3xl">
                        <img src="/images/logo.png" class="w-10 h-10" alt="">
                    </span>
                    BloomPetals
                </a>

                <hr>

                <a href="/" class="py-2 hover:text-pink-600">Home</a>
                <a href="{{ route('collection') }}" class="py-2 hover:text-pink-600">Collection</a>

                <!-- SPESIAL EVENT (FIXED) -->
                <div x-data="{ open:false }" x-effect="open = false" class="flex flex-col">
                    <button
                        @click="open = !open"
                        class="py-2 hover:text-pink-600 flex justify-between items-center"
                    >
                        Spesial Event
                        <span class="text-sm">▾</span>
                    </button>

                    <div
                        x-show="open"
                        x-transition
                        x-cloak
                        class="pl-4 flex flex-col text-sm text-gray-600"
                    >
                        <a href="{{ route('spesial-event', 'valentine') }}" class="py-1 hover:text-pink-600">Valentine</a>
                        <a href="{{ route('spesial-event', 'birthday') }}" class="py-1 hover:text-pink-600">Birthday</a>
                        <a href="{{ route('spesial-event', 'graduation') }}" class="py-1 hover:text-pink-600">Graduation</a>
                        <a href="{{ route('spesial-event', 'mothers-day') }}" class="py-1 hover:text-pink-600">Mother’s Day</a>
                        <a href="{{ route('spesial-event', 'wedding') }}" class="py-1 hover:text-pink-600">Wedding</a>
                    </div>
                </div>

                <a href="{{ route('favorite') }}" class="py-2 hover:text-pink-600">My Favorite</a>

                <a href="https://t.me/BloomPetals_bot" target="_blank" rel="noopener noreferrer"
                   class="py-2 hover:text-pink-600">
                    Help
                </a>

                <div class="mt-auto border-t pt-4">
                    @auth
                    <a href="{{ route('orders.index') }}" class="block py-2">
                        Riwayat Transaksi
                    </a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="text-left w-full py-2 text-pink-600">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="block py-2">Login</a>
                        <a href="{{ route('register') }}" class="block py-2 text-pink-600 font-semibold">
                            Register
                        </a>
                    @endauth
                </div>
            </div>
        </div>

            <!-- LEFT DESKTOP LOGO -->
            <div class="hidden md:flex items-center gap-8">
                <a href="{{ route('home') }}" class="text-2xl flex items-center gap-1 font-bold text-pink-600">
                    <span class="text-3xl">
                            <img
                            src="/images/logo.png"
                            alt="Bloom Petals"
                            class="w-12"
                            >
                        </span>
                        BloomPetals
                </a>
            </div>

            <!-- SEARCH MOBILE -->
            <div class="flex-1 mx-3 md:hidden">
                <form action="{{ route('search') }}" method="GET">
                    <input
                        name="q"
                        type="search"
                        placeholder="Search flowers..."
                        class="w-full bg-gray-100 rounded-full px-4 py-1 text-sm focus:outline-none"
                    >
                </form>
            </div>

            <!-- CENTER DESKTOP MENU -->
            <div class="hidden md:flex gap-6 text-sm font-medium
                        flex-1 justify-center items-center">
                <a href="/" class="hover:text-pink-600">Home</a>
                <a href="{{ route('collection') }}" class="hover:text-pink-600">Collection</a>
                <div class="relative group">
        <button class="hover:text-pink-600 flex items-center gap-1">
            Spesial Event
            <span class="text-xs">▾</span>
        </button>

        <div
            class="absolute top-full left-0 mt-2
                w-48 bg-white rounded-xl shadow-lg
                opacity-0 invisible group-hover:opacity-100 group-hover:visible
                transition-all duration-200
                flex flex-col overflow-hidden z-50"
        >
            <a href="{{ route('spesial-event', 'valentine') }}"
            class="px-4 py-2 hover:bg-pink-100">Valentine</a>

            <a href="{{ route('spesial-event', 'birthday') }}"
            class="px-4 py-2 hover:bg-pink-100">Birthday</a>

            <a href="{{ route('spesial-event', 'graduation') }}"
            class="px-4 py-2 hover:bg-pink-100">Graduation</a>

            <a href="{{ route('spesial-event', 'mothers-day') }}"
            class="px-4 py-2 hover:bg-pink-100">Mother’s Day</a>

            <a href="{{ route('spesial-event', 'wedding') }}"
            class="px-4 py-2 hover:bg-pink-100">Wedding</a>
        </div>
    </div>

                <a href="{{ route('favorite') }}" class="hover:text-pink-600">My Favorite</a>
                <a  href="https://t.me/BloomPetals_bot"
    target="_blank"
    rel="noopener noreferrer" class="hover:text-pink-600">Help</a>
            </div>

            <!-- RIGHT -->
            <div class="flex items-center gap-3 sm:gap-4">
                <!-- SEARCH DESKTOP -->
                <form class="hidden md:block" action="{{ route('search') }}" method="GET">
                    <input
                        name="q"
                        type="search"
                        placeholder="Search flowers..."
                        class="bg-gray-100 rounded-full px-4 py-2 text-sm focus:outline-none"
                    >
                </form>

                @auth
                <!-- CART -->
                <a href="{{ route('cart') }}" class="relative text-1xl hover:text-pink-600">
                    🛒
                </a>
                <a href="{{ route('orders.index') }}" class="hidden md:block hover:text-pink-600">Riwayat Transaksi</a>

                    <!-- LOGOUT -->
                    <form class="hidden md:block" action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-pink-600 hover:underline">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-pink-600">
                        Login
                    </a>
                    <a href="{{ route('register') }}"
                    class="bg-pink-600 text-white px-4 py-2 rounded hover:bg-pink-700">
                        Register
                    </a>
                @endauth
            </div>

        </div>
    </nav>


<script>
    const sidebar = document.getElementById('mobileSidebar');
    const btn = document.getElementById('mobileMenuBtn');

    btn.addEventListener('click', () => {
        sidebar.classList.remove('hidden');
    });

    function closeMobileMenu() {
        sidebar.classList.add('hidden');
    }
</script>

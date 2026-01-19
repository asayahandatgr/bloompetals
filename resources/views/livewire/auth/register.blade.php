<x-layouts.auth.simple>
<div class="min-h-screen w-full flex items-center justify-center px-4">

    <div class="w-full max-w-sm lg:max-w-4xl bg-transparent">

        <div class="grid grid-cols-1 lg:grid-cols-2 rounded-3xl overflow-hidden">

            {{-- DESKTOP LEFT --}}
            <div class="hidden lg:flex flex-col justify-center items-center
                        bg-gradient-to-br from-pink-400 to-pink-300
                        text-white p-12">
                <div class="flex items-center mb-6">
                    <span class="text-3xl">
                        <img
                        src="/images/logo.png"
                        alt="Bloom Petals"
                        class="w-16 h-16"
                        >
                    </span>
                    <h1 class="text-4xl font-bold">BloomPetals</h1>
                </div>
                <p class="opacity-90 text-center text-lg">
                    Flowers for every special moment
                </p>
            </div>

            {{-- FORM --}}
            <div class="bg-transparent lg:bg-white/70 lg:backdrop-blur-lg backdrop-blur-lg
                        px-6 py-10 sm:px-8 lg:px-14">

            {{-- MOBILE LOGO --}}
            <div class="flex flex-col items-center mb-10 lg:hidden select-none">
                <!-- BLOOM -->
                <h1 class="text-4xl font-bold text-pink-600 leading-none">
                    Bloom
                </h1>

                <!-- ICON + PETALS -->
                <div class="flex items-center">
                    <img
                        src="/images/logo.png"
                        alt="Bloom Petals"
                        class="w-18 h-18"
                    >
                    <h1 class="text-4xl font-bold text-pink-600 leading-none">
                        Petals
                    </h1>
                </div>
            </div>

                <div class="text-center mb-8">
                    <h2 class="text-2xl font-bold text-pink-600">Register</h2>
                    <p class="text-sm text-pink-500">Create your account</p>
                </div>

                <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
                    @csrf

                    {{-- NAME --}}
                    <input
                        type="text"
                        name="name"
                        placeholder="Nama Lengkap"
                        value="{{ old('name') }}"
                        required
                        class="w-full bg-white rounded-xl px-4 py-3
                               border border-pink-200
                               focus:ring-pink-400 focus:border-pink-400"
                    />

                    {{-- EMAIL --}}
                    <input
                        type="email"
                        name="email"
                        placeholder="Email"
                        value="{{ old('email') }}"
                        required
                        class="w-full bg-white rounded-xl px-4 py-3
                               border border-pink-200
                               focus:ring-pink-400 focus:border-pink-400"
                    />

                    {{-- PASSWORD --}}
                    <input
                        type="password"
                        name="password"
                        placeholder="Password"
                        required
                        class="w-full bg-white rounded-xl px-4 py-3
                               border border-pink-200
                               focus:ring-pink-400 focus:border-pink-400"
                    />

                    {{-- CONFIRM PASSWORD --}}
                    <input
                        type="password"
                        name="password_confirmation"
                        placeholder="Konfirmasi Password"
                        required
                        class="w-full bg-white rounded-xl px-4 py-3
                               border border-pink-200
                               focus:ring-pink-400 focus:border-pink-400"
                    />

                    <button
                        type="submit"
                        class="w-full py-3 rounded-full text-white font-semibold
                               bg-gradient-to-r from-pink-400 to-pink-300
                               shadow-md active:scale-95 transition">
                        Daftar
                    </button>
                </form>

                <div class="text-center text-sm text-pink-500 mt-6">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-semibold underline">
                        Login
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
</x-layouts.auth.simple>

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
                    <h2 class="text-2xl font-bold text-pink-600">Login</h2>
                    <p class="text-sm text-pink-500">Welcome</p>
                </div>

                <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                    @csrf

                    {{-- EMAIL --}}
                    <div class="relative">
                        <input
                            type="email"
                            name="email"
                            placeholder="Email"
                            required
                            class="w-full bg-white rounded-xl px-4 py-3 pr-10
                                   border border-pink-200
                                   focus:ring-pink-400 focus:border-pink-400"
                        />
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-pink-400">
                            ✕
                        </span>
                    </div>

                    {{-- PASSWORD --}}
                    <div class="relative">
                        <input
                            type="password"
                            name="password"
                            placeholder="Password"
                            required
                            class="w-full bg-white rounded-xl px-4 py-3 pr-10
                                   border border-pink-200
                                   focus:ring-pink-400 focus:border-pink-400"
                        />
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-pink-400">
                            👁
                        </span>
                    </div>

                    <div class="flex justify-between text-xs">
                        <a href="{{ route('password.request') }}"
                           class="text-pink-500">
                            Lupa Password?
                        </a>
                    </div>

                    <button
                        type="submit"
                        class="w-full py-3 rounded-full text-white font-semibold
                               bg-gradient-to-r from-pink-400 to-pink-300
                               shadow-md active:scale-95 transition">
                        Login
                    </button>
                </form>

                {{-- REGISTER LINK --}}
                <div class="text-center mt-6 text-sm text-pink-500">
                    Belum punya akun?
                    <a href="{{ route('register') }}"
                       class="font-semibold text-pink-600 hover:underline">
                        Register
                    </a>
                </div>

                {{-- SOCIAL --}}
                {{-- <div class="mt-8">
                    <div class="flex items-center gap-3 text-pink-400 text-xs mb-4">
                        <div class="flex-1 h-px bg-pink-300"></div>
                        Login With
                        <div class="flex-1 h-px bg-pink-300"></div>
                    </div>

                    <div class="flex justify-center gap-6 text-2xl">
                        <button class="text-red-500">G</button>
                        <button class="text-blue-500">f</button>
                        <button></button>
                    </div>
                </div> --}}

            </div>
        </div>
    </div>
</div>
</x-layouts.auth.simple>

<x-guest-layout>
    <!-- ========================================= -->
    <!-- LOGIN PAGE - FULL SCREEN -->
    <!-- ========================================= -->
    <div class="min-h-screen w-full flex items-center justify-center bg-gradient-to-br from-emerald-50 via-white to-green-50 px-4 relative overflow-hidden">

        <!-- ========================================= -->
        <!-- FLOATING MEDICAL TOOLS - BACKGROUND -->
        <!-- ========================================= -->
        <div class="absolute inset-0 z-0 pointer-events-none overflow-hidden">
            <!-- Bandaid -->
            <div class="absolute top-5 left-5 sm:left-10 text-5xl sm:text-6xl md:text-7xl opacity-10 animate-float-medical" style="animation-delay: 0s; transform: rotate(-15deg);">
                🩹
            </div>
            
            <!-- Injection -->
            <div class="absolute top-1/3 right-5 sm:right-10 text-5xl sm:text-6xl md:text-7xl opacity-10 animate-float-medical" style="animation-delay: 1.5s; transform: rotate(20deg);">
                💉
            </div>
            
            <!-- Stethoscope -->
            <div class="absolute bottom-1/4 left-5 sm:left-10 text-5xl sm:text-6xl md:text-7xl opacity-10 animate-float-medical" style="animation-delay: 3s; transform: rotate(-10deg);">
                🩺
            </div>
            
            <!-- Pill / Capsule -->
            <div class="absolute top-1/4 left-1/3 text-4xl sm:text-5xl md:text-6xl opacity-8 animate-float-medical" style="animation-delay: 0.8s; transform: rotate(25deg);">
                💊
            </div>
            
            <!-- DNA Helix -->
            <div class="absolute bottom-1/3 right-1/4 text-4xl sm:text-5xl md:text-6xl opacity-8 animate-float-medical" style="animation-delay: 2.2s; transform: rotate(-25deg);">
                🧬
            </div>
            
            <!-- Heart Monitor -->
            <div class="absolute top-1/2 left-5 sm:left-10 text-4xl sm:text-5xl md:text-6xl opacity-8 animate-float-medical" style="animation-delay: 1.2s; transform: rotate(10deg);">
                ❤️‍🩹
            </div>
            
            <!-- Hospital -->
            <div class="absolute bottom-10 right-5 sm:right-10 text-4xl sm:text-5xl md:text-6xl opacity-8 animate-float-medical" style="animation-delay: 2.8s; transform: rotate(-5deg);">
                🏥
            </div>
            
            <!-- Microscope -->
            <div class="absolute top-2/3 left-1/4 text-4xl sm:text-5xl md:text-6xl opacity-7 animate-float-medical" style="animation-delay: 1.8s; transform: rotate(15deg);">
                🔬
            </div>
            
            <!-- Thermometer -->
            <div class="absolute top-1/2 right-1/3 text-4xl sm:text-5xl md:text-6xl opacity-7 animate-float-medical" style="animation-delay: 3.5s; transform: rotate(-20deg);">
                🌡️
            </div>
            
            <!-- Scalpel -->
            <div class="absolute bottom-1/4 right-1/3 text-4xl sm:text-5xl md:text-6xl opacity-6 animate-float-medical" style="animation-delay: 0.5s; transform: rotate(30deg);">
                🔪
            </div>
            
            <!-- Petri Dish -->
            <div class="absolute top-1/5 right-1/5 text-4xl sm:text-5xl md:text-6xl opacity-6 animate-float-medical" style="animation-delay: 2.5s; transform: rotate(-8deg);">
                🧫
            </div>
            
            <!-- Tooth -->
            <div class="absolute top-2/3 right-1/5 text-4xl sm:text-5xl md:text-6xl opacity-6 animate-float-medical" style="animation-delay: 1.0s; transform: rotate(12deg);">
                🦷
            </div>
            
            <!-- Eye -->
            <div class="absolute bottom-1/5 left-1/5 text-4xl sm:text-5xl md:text-6xl opacity-6 animate-float-medical" style="animation-delay: 3.2s; transform: rotate(-12deg);">
                👁️
            </div>
        </div>

        <!-- ========================================= -->
        <!-- ANIMATED BACKGROUND BLOBS -->
        <!-- ========================================= -->
        <div class="absolute top-0 left-0 w-72 h-72 bg-emerald-200 rounded-full blur-3xl opacity-20 animate-pulse z-0"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-green-200 rounded-full blur-3xl opacity-20 animate-pulse delay-1000 z-0"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-emerald-100 rounded-full blur-3xl opacity-15 animate-pulse delay-2000 z-0"></div>

        <!-- ========================================= -->
        <!-- MAIN CONTAINER - CENTERED -->
        <!-- ========================================= -->
        <div class="w-full max-w-md relative z-20">

            <!-- ========================================= -->
            <!-- BRANDING HEADER -->
            <!-- ========================================= -->
            <div class="text-center mb-6">
               
                <h2 class="mt-2 text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-green-600">
                    Med<span class="text-emerald-700">Aware</span>
                </h2>
                <p class="text-xs text-emerald-600/80 font-medium mt-1">AI-Powered Public Health Platform</p>
            </div>

            <!-- ========================================= -->
            <!-- LOGIN CARD -->
            <!-- ========================================= -->
            <div class="bg-white/95 backdrop-blur-xl shadow-2xl rounded-2xl p-6 border border-emerald-100/50">

                <!-- Session Status -->
                <x-auth-session-status class="mb-4 text-sm text-emerald-600" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <!-- ========================================= -->
                    <!-- EMAIL FIELD -->
                    <!-- ========================================= -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Email Address <span class="text-emerald-500">*</span>
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400 group-focus-within:text-emerald-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="sarah@medaware.com"
                                class="w-full pl-10 pr-3 py-2.5 text-sm text-gray-800 placeholder-gray-400 bg-white/95 border-2 border-gray-200 rounded-xl focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all duration-300 outline-none @error('email') border-red-400 ring-2 ring-red-400/20 @enderror"
                            >
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-red-600" />
                    </div>

                    <!-- ========================================= -->
                    <!-- PASSWORD FIELD -->
                    <!-- ========================================= -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Password <span class="text-emerald-500">*</span>
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400 group-focus-within:text-emerald-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="Enter your password"
                                class="w-full pl-10 pr-10 py-2.5 text-sm text-gray-800 placeholder-gray-400 bg-white/95 border-2 border-gray-200 rounded-xl focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all duration-300 outline-none @error('password') border-red-400 ring-2 ring-red-400/20 @enderror"
                            >
                            <button
                                type="button"
                                onclick="togglePassword('password', this)"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-emerald-600 transition-colors"
                            >
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-red-600" />
                    </div>

                    <!-- ========================================= -->
                    <!-- REMEMBER ME & FORGOT PASSWORD -->
                    <!-- ========================================= -->
                    <div class="flex items-center justify-between">
                        <label for="remember_me" class="flex items-center cursor-pointer group">
                            <input
                                id="remember_me"
                                type="checkbox"
                                name="remember"
                                class="w-4 h-4 border-2 border-gray-300 rounded focus:ring-emerald-500 focus:ring-offset-2 text-emerald-600 transition-all duration-200"
                            >
                            <span class="ml-2 text-sm text-gray-600 group-hover:text-gray-800 transition-colors">Remember me</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm text-emerald-600 hover:text-emerald-700 font-medium hover:underline transition-all">
                                Forgot password?
                            </a>
                        @endif
                    </div>

                    <!-- ========================================= -->
                    <!-- LOGIN BUTTON -->
                    <!-- ========================================= -->
                    <button
                        type="submit"
                        class="w-full bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white font-bold py-3 rounded-xl shadow-lg shadow-emerald-200/50 transition-all duration-300 hover:scale-[1.02] hover:shadow-xl flex items-center justify-center gap-2 group relative overflow-hidden"
                    >
                        <span class="absolute inset-0 w-0 bg-gradient-to-r from-transparent via-white/10 to-transparent group-hover:w-full transition-all duration-700"></span>
                        <svg class="w-5 h-5 group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                        </svg>
                        <span>Log In</span>
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </button>

                    <!-- ========================================= -->
                    <!-- REGISTER LINK -->
                    <!-- ========================================= -->
                    <div class="text-center pt-2">
                        <p class="text-sm text-gray-600">
                            Don't have an account?
                            <a href="{{ route('register') }}" class="text-emerald-600 hover:text-emerald-700 font-semibold hover:underline transition-all">
                                Create one →
                            </a>
                        </p>
                    </div>
                </form>
            </div>

            <!-- ========================================= -->
            <!-- FOOTER -->
            <!-- ========================================= -->
            <div class="mt-4 text-center">
                <p class="text-xs text-gray-400">
                    🔒 Secured & encrypted · © 2024 MedAware
                </p>
            </div>
        </div>
    </div>

    <!-- ========================================= -->
    <!-- STYLES -->
    <!-- ========================================= -->
    <style>
        /* Floating Medical Tools Animation */
        @keyframes float-medical {
            0%, 100% {
                transform: translateY(0px) rotate(var(--rotation, 0deg)) scale(1);
                opacity: 0.08;
            }
            25% {
                transform: translateY(-20px) rotate(calc(var(--rotation, 0deg) + 5deg)) scale(1.05);
                opacity: 0.15;
            }
            50% {
                transform: translateY(-35px) rotate(calc(var(--rotation, 0deg) - 3deg)) scale(1.1);
                opacity: 0.12;
            }
            75% {
                transform: translateY(-15px) rotate(calc(var(--rotation, 0deg) + 8deg)) scale(1.03);
                opacity: 0.18;
            }
        }

        .animate-float-medical {
            animation: float-medical 8s ease-in-out infinite;
            --rotation: 0deg;
        }

        /* Individual rotations and durations for each medical tool */
        .animate-float-medical:nth-child(1) { --rotation: -15deg; animation-duration: 9s; }
        .animate-float-medical:nth-child(2) { --rotation: 20deg; animation-duration: 11s; }
        .animate-float-medical:nth-child(3) { --rotation: -10deg; animation-duration: 10s; }
        .animate-float-medical:nth-child(4) { --rotation: 25deg; animation-duration: 8.5s; }
        .animate-float-medical:nth-child(5) { --rotation: -25deg; animation-duration: 12s; }
        .animate-float-medical:nth-child(6) { --rotation: 10deg; animation-duration: 9.5s; }
        .animate-float-medical:nth-child(7) { --rotation: -5deg; animation-duration: 10.5s; }
        .animate-float-medical:nth-child(8) { --rotation: 15deg; animation-duration: 8s; }
        .animate-float-medical:nth-child(9) { --rotation: -20deg; animation-duration: 11.5s; }
        .animate-float-medical:nth-child(10) { --rotation: 30deg; animation-duration: 9.8s; }
        .animate-float-medical:nth-child(11) { --rotation: -8deg; animation-duration: 10.2s; }
        .animate-float-medical:nth-child(12) { --rotation: 12deg; animation-duration: 9.3s; }
        .animate-float-medical:nth-child(13) { --rotation: -12deg; animation-duration: 10.8s; }

        /* Reduced Motion */
        @media (prefers-reduced-motion: reduce) {
            .animate-float-medical {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transform: none !important;
            }
        }
    </style>

    <!-- ========================================= -->
    <!-- SCRIPTS -->
    <!-- ========================================= -->
    <script>
        function togglePassword(id, button) {
            const input = document.getElementById(id);
            const isPassword = input.type === 'password';
            
            input.type = isPassword ? 'text' : 'password';
            
            button.innerHTML = isPassword ? `
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                </svg>
            ` : `
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
            `;
        }
    </script>
</x-guest-layout>
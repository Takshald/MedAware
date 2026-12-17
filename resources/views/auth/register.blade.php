<x-guest-layout>
    <!-- ========================================= -->
    <!-- REGISTER PAGE - WITH FLOATING MEDICAL TOOLS -->
    <!-- ========================================= -->
    <div class="min-h-screen flex items-center justify-center px-4 relative overflow-hidden">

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
            
            <!-- Medical Alert -->
            <div class="absolute top-1/4 right-1/4 text-4xl sm:text-5xl md:text-6xl opacity-6 animate-float-medical" style="animation-delay: 1.5s; transform: rotate(18deg);">
                🚑
            </div>
            
            <!-- Blood Drop -->
            <div class="absolute bottom-1/3 left-1/5 text-4xl sm:text-5xl md:text-6xl opacity-6 animate-float-medical" style="animation-delay: 2.8s; transform: rotate(-15deg);">
                🩸
            </div>
        </div>

        <!-- ========================================= -->
        <!-- CUSTOM BACKGROUND IMAGE -->
        <!-- ========================================= -->
       

        <!-- ========================================= -->
        <!-- ANIMATED BACKGROUND ELEMENTS -->
        <!-- ========================================= -->
        <div class="absolute top-0 left-0 w-72 h-72 bg-emerald-200 rounded-full blur-3xl opacity-15 animate-pulse z-0"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-green-200 rounded-full blur-3xl opacity-15 animate-pulse delay-1000 z-0"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-emerald-100 rounded-full blur-3xl opacity-10 animate-pulse delay-2000 z-0"></div>

        <!-- ========================================= -->
        <!-- MAIN CONTAINER -->
        <!-- ========================================= -->
        <div class="w-full max-w-md relative z-20">

            <!-- ========================================= -->
            <!-- BRANDING HEADER - COMPACT -->
            <!-- ========================================= -->
            <div class="text-center mb-4">
                
                <h2 class="mt-1 text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-green-600">
                    Med<span class="text-emerald-700">Aware</span>
                </h2>
                <p class="text-xs text-emerald-600/80 font-medium">AI-Powered Public Health Platform</p>
            </div>

            <!-- ========================================= -->
            <!-- REGISTER CARD - COMPACT -->
            <!-- ========================================= -->
            <div class="bg-white/95 backdrop-blur-xl shadow-2xl rounded-2xl p-5 border border-emerald-100/50">

                <form method="POST" action="{{ route('register') }}" class="space-y-3">
                    @csrf

                    <!-- ========================================= -->
                    <!-- FULL NAME FIELD - COMPACT -->
                    <!-- ========================================= -->
                    <div>
                        <label for="name" class="block text-xs font-semibold text-gray-700 mb-1">
                            Full Name <span class="text-emerald-500">*</span>
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-400 group-focus-within:text-emerald-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <input
                                id="name"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                autofocus
                                autocomplete="name"
                                placeholder="Dr. Sarah Johnson"
                                class="w-full pl-9 pr-3 py-2 text-sm text-gray-800 placeholder-gray-400 bg-white/95 border-2 border-gray-200 rounded-xl focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all duration-300 outline-none @error('name') border-red-400 ring-2 ring-red-400/20 @enderror"
                            >
                        </div>
                        @error('name')
                            <p class="mt-1 text-xs text-red-600 flex items-center gap-1">
                                <svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- ========================================= -->
                    <!-- EMAIL FIELD - COMPACT -->
                    <!-- ========================================= -->
                    <div>
                        <label for="email" class="block text-xs font-semibold text-gray-700 mb-1">
                            Email Address <span class="text-emerald-500">*</span>
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-400 group-focus-within:text-emerald-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="username"
                                placeholder="sarah@medaware.com"
                                class="w-full pl-9 pr-3 py-2 text-sm text-gray-800 placeholder-gray-400 bg-white/95 border-2 border-gray-200 rounded-xl focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all duration-300 outline-none @error('email') border-red-400 ring-2 ring-red-400/20 @enderror"
                            >
                        </div>
                        @error('email')
                            <p class="mt-1 text-xs text-red-600 flex items-center gap-1">
                                <svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- ========================================= -->
                    <!-- PASSWORD FIELD - COMPACT -->
                    <!-- ========================================= -->
                    <div>
                        <label for="password" class="block text-xs font-semibold text-gray-700 mb-1">
                            Password <span class="text-emerald-500">*</span>
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-400 group-focus-within:text-emerald-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="new-password"
                                placeholder="Create strong password"
                                class="w-full pl-9 pr-9 py-2 text-sm text-gray-800 placeholder-gray-400 bg-white/95 border-2 border-gray-200 rounded-xl focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all duration-300 outline-none @error('password') border-red-400 ring-2 ring-red-400/20 @enderror"
                            >
                            <button
                                type="button"
                                onclick="togglePassword('password', this)"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-emerald-600 transition-colors"
                            >
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1 text-xs text-red-600 flex items-center gap-1">
                                <svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                        <div class="mt-1 flex items-center gap-2">
                            <div class="flex-1 h-1 bg-gray-200 rounded-full overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-emerald-400 to-green-400 rounded-full transition-all duration-500" id="passwordStrength" style="width: 0%"></div>
                            </div>
                            <span class="text-[10px] font-medium text-gray-500" id="passwordStrengthText">Weak</span>
                        </div>
                    </div>

                    <!-- ========================================= -->
                    <!-- CONFIRM PASSWORD FIELD - COMPACT -->
                    <!-- ========================================= -->
                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold text-gray-700 mb-1">
                            Confirm Password <span class="text-emerald-500">*</span>
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-400 group-focus-within:text-emerald-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                            </div>
                            <input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                placeholder="Confirm your password"
                                class="w-full pl-9 pr-9 py-2 text-sm text-gray-800 placeholder-gray-400 bg-white/95 border-2 border-gray-200 rounded-xl focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all duration-300 outline-none @error('password_confirmation') border-red-400 ring-2 ring-red-400/20 @enderror"
                            >
                            <button
                                type="button"
                                onclick="togglePassword('password_confirmation', this)"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-emerald-600 transition-colors"
                            >
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                        @error('password_confirmation')
                            <p class="mt-1 text-xs text-red-600 flex items-center gap-1">
                                <svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- ========================================= -->
                    <!-- TERMS & CONDITIONS - COMPACT -->
                    <!-- ========================================= -->
                    <div class="flex items-start gap-2">
                        <input
                            id="terms"
                            type="checkbox"
                            required
                            class="mt-0.5 w-3.5 h-3.5 border-2 border-gray-300 rounded focus:ring-emerald-500 focus:ring-offset-2 text-emerald-600 transition-all duration-200"
                        >
                        <label for="terms" class="text-[11px] text-gray-600 leading-relaxed">
                            I agree to the
                            <a href="#" class="text-emerald-600 hover:text-emerald-700 font-medium hover:underline transition-all">Terms</a>
                            &
                            <a href="#" class="text-emerald-600 hover:text-emerald-700 font-medium hover:underline transition-all">Privacy</a>
                        </label>
                    </div>

                    <!-- ========================================= -->
                    <!-- SUBMIT BUTTON - COMPACT -->
                    <!-- ========================================= -->
                    <button
                        type="submit"
                        class="w-full bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white font-bold py-2.5 rounded-xl shadow-lg shadow-emerald-200/50 transition-all duration-300 hover:scale-[1.01] hover:shadow-xl flex items-center justify-center gap-2 group relative overflow-hidden text-sm"
                    >
                        <span class="absolute inset-0 w-0 bg-gradient-to-r from-transparent via-white/10 to-transparent group-hover:w-full transition-all duration-700"></span>
                        <svg class="w-4 h-4 group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                        <span>Create Account</span>
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </button>

                    <!-- ========================================= -->
                    <!-- LOGIN LINK - COMPACT -->
                    <!-- ========================================= -->
                    <div class="text-center pt-1">
                        <p class="text-xs text-gray-600">
                            Already have an account?
                            <a href="{{ route('login') }}" class="text-emerald-600 hover:text-emerald-700 font-semibold hover:underline transition-all">
                                Sign in →
                            </a>
                        </p>
                    </div>
                </form>
            </div>

            <!-- ========================================= -->
            <!-- FOOTER - COMPACT -->
            <!-- ========================================= -->
            <div class="mt-3 text-center">
                <p class="text-[10px] text-gray-400">
                    🔒 Secured & encrypted · © 2024 MedAware
                </p>
            </div>
        </div>
    </div>

    <!-- ========================================= -->
    <!-- STYLES - FIXED FLOATING ANIMATION -->
    <!-- ========================================= -->
    <style>
        /* Floating Medical Tools Animation - Fixed */
        .animate-float-medical {
            animation: floatMedical 8s ease-in-out infinite;
        }

        @keyframes floatMedical {
            0% {
                transform: translateY(0px) rotate(var(--rotation, 0deg)) scale(1);
                opacity: 0.08;
            }
            25% {
                transform: translateY(-25px) rotate(calc(var(--rotation, 0deg) + 8deg)) scale(1.05);
                opacity: 0.15;
            }
            50% {
                transform: translateY(-40px) rotate(calc(var(--rotation, 0deg) - 5deg)) scale(1.1);
                opacity: 0.12;
            }
            75% {
                transform: translateY(-15px) rotate(calc(var(--rotation, 0deg) + 5deg)) scale(1.03);
                opacity: 0.18;
            }
            100% {
                transform: translateY(0px) rotate(var(--rotation, 0deg)) scale(1);
                opacity: 0.08;
            }
        }

        /* Individual durations for each medical tool */
        .animate-float-medical:nth-child(1) { animation-duration: 9s; --rotation: -15deg; }
        .animate-float-medical:nth-child(2) { animation-duration: 11s; --rotation: 20deg; }
        .animate-float-medical:nth-child(3) { animation-duration: 10s; --rotation: -10deg; }
        .animate-float-medical:nth-child(4) { animation-duration: 8.5s; --rotation: 25deg; }
        .animate-float-medical:nth-child(5) { animation-duration: 12s; --rotation: -25deg; }
        .animate-float-medical:nth-child(6) { animation-duration: 9.5s; --rotation: 10deg; }
        .animate-float-medical:nth-child(7) { animation-duration: 10.5s; --rotation: -5deg; }
        .animate-float-medical:nth-child(8) { animation-duration: 8s; --rotation: 15deg; }
        .animate-float-medical:nth-child(9) { animation-duration: 11.5s; --rotation: -20deg; }
        .animate-float-medical:nth-child(10) { animation-duration: 9.8s; --rotation: 30deg; }
        .animate-float-medical:nth-child(11) { animation-duration: 10.2s; --rotation: -8deg; }
        .animate-float-medical:nth-child(12) { animation-duration: 9.3s; --rotation: 12deg; }
        .animate-float-medical:nth-child(13) { animation-duration: 10.8s; --rotation: -12deg; }
        .animate-float-medical:nth-child(14) { animation-duration: 9.6s; --rotation: 18deg; }
        .animate-float-medical:nth-child(15) { animation-duration: 10.4s; --rotation: -15deg; }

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
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                </svg>
            ` : `
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
            `;
        }

        document.getElementById('password')?.addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('passwordStrength');
            const strengthText = document.getElementById('passwordStrengthText');
            
            let strength = 0;
            if (password.length >= 8) strength += 25;
            if (password.match(/[a-z]/)) strength += 25;
            if (password.match(/[A-Z]/)) strength += 25;
            if (password.match(/[0-9]/) || password.match(/[^a-zA-Z0-9]/)) strength += 25;
            
            strengthBar.style.width = strength + '%';
            
            if (strength < 50) {
                strengthText.textContent = 'Weak';
                strengthText.style.color = '#ef4444';
            } else if (strength < 75) {
                strengthText.textContent = 'Medium';
                strengthText.style.color = '#f59e0b';
            } else {
                strengthText.textContent = 'Strong';
                strengthText.style.color = '#22c55e';
            }
        });
    </script>
</x-guest-layout>s
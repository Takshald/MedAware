@extends('layouts.app')

@section('title', 'MedAware - AI Powered Healthcare Assistant')

@section('content')

<!-- ========================= -->
<!-- 3D HERO SECTION -->
<!-- ========================= -->
<section id="home" class="relative overflow-hidden min-h-[90vh] flex items-center py-12" style="background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 30%, #f0f9ff 70%, #ecfdf5 100%);">
    
    <!-- 3D Background Particles -->
    <div id="particles-container" class="absolute inset-0 z-0"></div>
    
    <!-- Floating Medical Tools - Background -->
    <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
        <!-- Bandaid -->
        <div class="absolute top-10 left-5 sm:left-10 text-6xl sm:text-7xl md:text-8xl opacity-10 animate-float-medical" style="animation-delay: 0s; transform: rotate(-15deg);">
            🩹
        </div>
        
        <!-- Injection -->
        <div class="absolute top-1/3 right-5 sm:right-10 text-6xl sm:text-7xl md:text-8xl opacity-10 animate-float-medical" style="animation-delay: 1.5s; transform: rotate(20deg);">
            💉
        </div>
        
        <!-- Stethoscope -->
        <div class="absolute bottom-1/4 left-5 sm:left-10 text-6xl sm:text-7xl md:text-8xl opacity-10 animate-float-medical" style="animation-delay: 3s; transform: rotate(-10deg);">
            🩺
        </div>
        
        <!-- Pill / Capsule -->
        <div class="absolute top-1/4 left-1/3 text-5xl sm:text-6xl md:text-7xl opacity-8 animate-float-medical" style="animation-delay: 0.8s; transform: rotate(25deg);">
            💊
        </div>
        
        <!-- Syringe -->
        <div class="absolute bottom-1/3 right-1/4 text-5xl sm:text-6xl md:text-7xl opacity-8 animate-float-medical" style="animation-delay: 2.2s; transform: rotate(-25deg);">
            🧬
        </div>
        
        <!-- Heart Monitor -->
        <div class="absolute top-1/2 left-5 sm:left-10 text-5xl sm:text-6xl md:text-7xl opacity-8 animate-float-medical" style="animation-delay: 1.2s; transform: rotate(10deg);">
            ❤️‍🩹
        </div>
        
        <!-- Medical Cross -->
        <div class="absolute bottom-10 right-5 sm:right-10 text-5xl sm:text-6xl md:text-7xl opacity-8 animate-float-medical" style="animation-delay: 2.8s; transform: rotate(-5deg);">
            🏥
        </div>
        
        <!-- Microscope -->
        <div class="absolute top-2/3 left-1/4 text-5xl sm:text-6xl md:text-7xl opacity-7 animate-float-medical" style="animation-delay: 1.8s; transform: rotate(15deg);">
            🔬
        </div>
        
        <!-- Thermometer -->
        <div class="absolute top-1/2 right-1/3 text-5xl sm:text-6xl md:text-7xl opacity-7 animate-float-medical" style="animation-delay: 3.5s; transform: rotate(-20deg);">
            🌡️
        </div>
        
        <!-- Scalpel / Medical Tool -->
        <div class="absolute bottom-1/4 right-1/3 text-5xl sm:text-6xl md:text-7xl opacity-6 animate-float-medical" style="animation-delay: 0.5s; transform: rotate(30deg);">
            🔪
        </div>
        
        <!-- DNA Helix -->
        <div class="absolute top-1/5 right-1/5 text-5xl sm:text-6xl md:text-7xl opacity-6 animate-float-medical" style="animation-delay: 2.5s; transform: rotate(-8deg);">
            🧬
        </div>
    </div>
    
    <!-- Animated 3D Gradient Orbs -->
    <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-emerald-400/10 rounded-full blur-3xl animate-float-3d"></div>
    <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-cyan-400/10 rounded-full blur-3xl animate-float-3d-delay"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-purple-400/5 rounded-full blur-3xl animate-pulse-3d"></div>

    <!-- 3D Grid Lines -->
    <div class="absolute inset-0 opacity-5" style="background-image: 
        linear-gradient(rgba(16, 185, 129, 0.1) 1px, transparent 1px),
        linear-gradient(90deg, rgba(16, 185, 129, 0.1) 1px, transparent 1px);
        background-size: 60px 60px;
        transform: perspective(500px) rotateX(5deg);
    "></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-20 relative w-full z-10">
        <div class="grid lg:grid-cols-2 gap-8 lg:gap-16 items-center">
            <!-- Left Content -->
            <div class="space-y-6 md:space-y-8 text-center lg:text-left order-2 lg:order-1">
                <span class="inline-flex items-center gap-2 bg-emerald-100/80 backdrop-blur-sm text-emerald-700 px-4 py-2 rounded-full font-semibold text-xs sm:text-sm shadow-lg border border-emerald-200/50 animate-glow-3d">
                    <span class="relative flex h-2 w-2 sm:h-3 sm:w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 sm:h-3 sm:w-3 bg-emerald-500"></span>
                    </span>
                    🚀 AI Powered Healthcare
                </span>

                <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl xl:text-8xl font-extrabold text-gray-800 leading-tight tracking-tight animate-slide-up">
                    Your
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-cyan-600 animate-gradient-3d">Smart</span>
                    Healthcare
                    <span class="block text-gray-700">Assistant</span>
                </h1>

                <p class="text-base sm:text-lg md:text-xl text-gray-600 leading-relaxed max-w-lg mx-auto lg:mx-0 animate-slide-up-delay">
                    MedAware uses advanced AI to understand symptoms, predict diseases, and connect you with the right healthcare providers instantly.
                </p>

                <div class="flex flex-wrap justify-center lg:justify-start gap-3 sm:gap-4 pt-2">
                    <a href="{{ route('register') }}" class="group relative inline-flex items-center gap-2 px-6 sm:px-8 py-3 sm:py-4 rounded-xl font-semibold text-sm sm:text-base text-white overflow-hidden transition-all duration-300 hover:scale-105 hover:shadow-2xl hover:shadow-emerald-500/30">
                        <span class="absolute inset-0 bg-gradient-to-r from-emerald-600 to-cyan-600"></span>
                        <span class="absolute inset-0 bg-gradient-to-r from-emerald-700 to-cyan-700 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                        <span class="relative z-10 flex items-center gap-2">
                            Get Started Free
                            <span class="inline-block transition-transform duration-300 group-hover:translate-x-1">→</span>
                        </span>
                    </a>
                    <a href="#features" class="group relative inline-flex items-center gap-2 px-6 sm:px-8 py-3 sm:py-4 rounded-xl font-semibold text-sm sm:text-base text-emerald-600 border-2 border-emerald-200 hover:border-emerald-400 transition-all duration-300 hover:scale-105 hover:shadow-xl hover:bg-emerald-50">
                        <span>Explore Features</span>
                        <span class="inline-block transition-transform duration-300 group-hover:translate-x-1">→</span>
                    </a>
                </div>

                <!-- 3D Trust Badges -->
                <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4 sm:gap-6 pt-2">
                    <div class="flex -space-x-2">
                        @foreach([1,2,3,4] as $i)
                        <img class="w-8 h-8 sm:w-10 sm:h-10 rounded-full border-2 border-white shadow-lg hover:scale-110 transition-transform duration-300" src="https://i.pravatar.cc/100?img={{ $i }}" alt="User" loading="lazy">
                        @endforeach
                        <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full border-2 border-white bg-gradient-to-r from-emerald-500 to-cyan-500 flex items-center justify-center text-xs font-bold text-white shadow-lg hover:scale-110 transition-transform duration-300">+5k</div>
                    </div>
                    <div>
                        <div class="flex text-yellow-400 text-sm sm:text-base">★★★★★</div>
                        <p class="text-xs sm:text-sm text-gray-500">Trusted by 5,000+ users</p>
                    </div>
                </div>
            </div>

            <!-- Right 3D Image -->
            <div class="relative order-1 lg:order-2 perspective-1000">
                <div class="relative rounded-2xl sm:rounded-3xl overflow-hidden shadow-2xl transform hover:rotate-y-6 hover:scale-105 transition-all duration-700">
                    <img src="https://images.unsplash.com/photo-1631217868264-e5b90bb7e133?w=800&h=600&fit=crop&crop=center" alt="Healthcare AI" class="w-full h-auto object-cover" loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-transparent"></div>
                    
                    <!-- 3D Glowing Border -->
                    <div class="absolute inset-0 rounded-2xl sm:rounded-3xl border border-emerald-500/30 shadow-[inset_0_0_50px_rgba(16,185,129,0.05)] animate-pulse-border"></div>
                </div>

                <!-- 3D Floating Cards -->
                <div class="absolute -bottom-4 -left-3 sm:-bottom-6 sm:-left-6 bg-white/90 backdrop-blur-xl rounded-xl sm:rounded-2xl shadow-2xl p-3 sm:p-5 border border-gray-200/50 transform hover:rotate-3 hover:scale-110 transition-all duration-500 animate-float-card">
                    <div class="flex items-center gap-3 sm:gap-4">
                        <div class="w-10 h-10 sm:w-14 sm:h-14 bg-gradient-to-br from-emerald-100 to-emerald-200 rounded-xl sm:rounded-2xl flex items-center justify-center text-2xl sm:text-3xl shadow-lg animate-pulse-soft">❤️</div>
                        <div>
                            <h3 class="font-bold text-gray-800 text-sm sm:text-lg">AI Diagnosis</h3>
                            <p class="text-xs text-gray-500">Accurate & Fast</p>
                            <span class="inline-block mt-1 text-[10px] sm:text-xs font-medium text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">98% accuracy</span>
                        </div>
                    </div>
                </div>

                <div class="absolute -top-3 -right-3 sm:-top-4 sm:-right-4 bg-white/90 backdrop-blur-xl rounded-xl sm:rounded-2xl shadow-2xl p-3 sm:p-4 border border-gray-200/50 transform hover:-rotate-3 hover:scale-110 transition-all duration-500 animate-float-card-delay hidden sm:block">
                    <div class="flex items-center gap-2 sm:gap-3">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-br from-blue-100 to-blue-200 rounded-xl sm:rounded-2xl flex items-center justify-center text-xl sm:text-2xl shadow-lg">🏥</div>
                        <div>
                            <p class="text-xs sm:text-sm font-bold text-gray-800">300+ Hospitals</p>
                            <p class="text-[10px] sm:text-xs text-gray-500">Nearby available</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================= -->
<!-- 3D STATISTICS -->
<!-- ========================= -->
<section class="py-12 md:py-16 bg-white relative" aria-label="Statistics">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            @php
            $stats = [
                ['icon' => '🦠', 'number' => '150+', 'label' => 'Diseases Covered', 'color' => 'emerald'],
                ['icon' => '🩹', 'number' => '500+', 'label' => 'Symptoms Analyzed', 'color' => 'blue'],
                ['icon' => '🤖', 'number' => '24/7', 'label' => 'AI Support', 'color' => 'purple'],
                ['icon' => '🏥', 'number' => '300+', 'label' => 'Hospitals Network', 'color' => 'rose'],
            ];
            @endphp
            @foreach($stats as $stat)
            <div class="group bg-gray-50 rounded-2xl sm:rounded-3xl p-4 sm:p-8 hover:bg-gray-100 transition-all duration-500 hover:-translate-y-3 hover:shadow-2xl border border-gray-200/50 text-center perspective-500 hover:rotate-x-2">
                <div class="text-3xl sm:text-5xl group-hover:scale-110 group-hover:rotate-12 transition-transform duration-500" aria-hidden="true">{{ $stat['icon'] }}</div>
                <h2 class="mt-3 sm:mt-5 text-3xl sm:text-5xl font-bold text-{{ $stat['color'] }}-600 group-hover:scale-110 transition-transform duration-300">{{ $stat['number'] }}</h2>
                <p class="mt-2 text-xs sm:text-base text-gray-600 font-medium">{{ $stat['label'] }}</p>
                <div class="mt-2 h-1 w-8 sm:w-12 bg-{{ $stat['color'] }}-200 rounded-full group-hover:w-16 sm:group-hover:w-24 transition-all duration-500 mx-auto" aria-hidden="true"></div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ========================= -->
<!-- 3D FEATURES -->
<!-- ========================= -->
<section id="features" class="py-16 md:py-24 bg-gray-50 relative" aria-label="Features">
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-emerald-200/20 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-cyan-200/20 rounded-full blur-3xl"></div>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="text-center max-w-3xl mx-auto">
            <span class="inline-flex items-center gap-2 bg-emerald-100 text-emerald-700 px-4 py-2 rounded-full font-semibold text-xs sm:text-sm border border-emerald-200/50">
                <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse" aria-hidden="true"></span>
                Why Choose MedAware
            </span>
            <h2 class="mt-4 sm:mt-6 text-3xl sm:text-4xl md:text-5xl font-bold text-gray-800 tracking-tight">
                Healthcare Made <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-cyan-600 animate-gradient-3d">Intelligent</span>
            </h2>
            <p class="mt-3 sm:mt-5 text-gray-600 text-base sm:text-lg md:text-xl leading-relaxed">
                Combining AI, NLP, disease prediction, hospital recommendations, and appointment booking into one smart platform.
            </p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8 mt-12 sm:mt-16">
            @php
            $features = [
                ['icon' => '🤖', 'title' => 'AI Chatbot', 'desc' => 'Chat naturally with MedAware AI and describe your symptoms in your own words.', 'color' => 'emerald'],
                ['icon' => '🩺', 'title' => 'Disease Prediction', 'desc' => 'AI predicts possible diseases based on your symptoms with high accuracy.', 'color' => 'blue'],
                ['icon' => '🚨', 'title' => 'Risk Assessment', 'desc' => 'Detect Low, Medium, High and Critical health risks instantly with clear indicators.', 'color' => 'purple'],
                ['icon' => '🏥', 'title' => 'Hospital Finder', 'desc' => 'Locate nearby hospitals and book appointments in seconds with real-time availability.', 'color' => 'rose'],
            ];
            @endphp
            @foreach($features as $feature)
            <div class="group bg-white rounded-2xl sm:rounded-3xl shadow-lg p-6 sm:p-8 hover:shadow-2xl hover:-translate-y-3 transition-all duration-500 border border-gray-200/50 text-center lg:text-left perspective-500 hover:rotate-y-2">
                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-{{ $feature['color'] }}-50 flex items-center justify-center text-3xl sm:text-4xl group-hover:scale-110 group-hover:rotate-12 transition-transform duration-500 mx-auto lg:mx-0" aria-hidden="true">{{ $feature['icon'] }}</div>
                <h3 class="text-lg sm:text-2xl font-bold mt-4 sm:mt-6 text-gray-800 group-hover:text-{{ $feature['color'] }}-600 transition-colors duration-300">{{ $feature['title'] }}</h3>
                <p class="text-gray-600 mt-2 sm:mt-3 text-sm sm:text-base leading-relaxed">{{ $feature['desc'] }}</p>
                <div class="mt-4 h-0.5 w-0 group-hover:w-full bg-gradient-to-r from-{{ $feature['color'] }}-400 to-transparent transition-all duration-700 mx-auto lg:mx-0" aria-hidden="true"></div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ========================= -->
<!-- 3D AI CHATBOT PREVIEW -->
<!-- ========================= -->
<section class="py-16 md:py-24 bg-gradient-to-r from-emerald-600 to-cyan-600 relative overflow-hidden" aria-label="AI Chatbot Preview">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-0 w-full h-full" style="background-image: 
            radial-gradient(circle at 20% 50%, rgba(255,255,255,0.1) 0%, transparent 50%),
            radial-gradient(circle at 80% 50%, rgba(255,255,255,0.1) 0%, transparent 50%);
        "></div>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="grid lg:grid-cols-2 gap-8 lg:gap-16 items-center">
            <div class="text-center lg:text-left">
                <span class="inline-block bg-white/20 text-white px-4 py-2 rounded-full font-semibold text-xs sm:text-sm backdrop-blur-sm border border-white/10 animate-glow-3d">🤖 AI Powered</span>
                <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold text-white mt-4 sm:mt-6 leading-tight tracking-tight">
                    Meet Your <span class="text-emerald-200">AI Doctor</span>
                </h2>
                <p class="text-base sm:text-lg md:text-xl text-emerald-100 mt-4 sm:mt-6 leading-relaxed">
                    Describe your symptoms naturally. Our AI understands your language, extracts symptoms, predicts diseases, assesses health risks, and recommends the next step.
                </p>
                <div class="flex flex-wrap justify-center lg:justify-start gap-3 sm:gap-4 mt-6 sm:mt-8">
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-2 bg-white text-emerald-700 px-6 sm:px-8 py-3 sm:py-4 rounded-xl font-bold hover:shadow-2xl transition-all hover:scale-105 hover:shadow-white/20 text-sm sm:text-base">
                        Start AI Chat <span class="text-xl transition-transform group-hover:translate-x-1" aria-hidden="true">→</span>
                    </a>
                </div>
            </div>

            <!-- 3D Chat Preview -->
            <div class="bg-white/10 backdrop-blur-xl rounded-2xl sm:rounded-3xl shadow-2xl p-4 sm:p-6 border border-white/20 transform perspective-1000 hover:rotate-y-3 transition-all duration-500">
                <div class="bg-white/10 backdrop-blur-sm rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-xl">
                    <div class="flex items-center gap-3 pb-3 sm:pb-4 border-b border-white/10">
                        <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gradient-to-r from-emerald-500 to-cyan-500 rounded-full flex items-center justify-center text-white text-xs sm:text-sm font-bold shadow-lg">AI</div>
                        <div>
                            <h4 class="font-bold text-white text-sm sm:text-base">MedAware Assistant</h4>
                            <p class="text-[10px] sm:text-xs text-emerald-400 flex items-center gap-1">
                                <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 bg-emerald-400 rounded-full inline-block animate-pulse" aria-hidden="true"></span>
                                Online & Ready
                            </p>
                        </div>
                    </div>

                    <div class="space-y-3 sm:space-y-4 mt-3 sm:mt-4">
                        <!-- User Message -->
                        <div class="flex justify-end animate-slideInRight">
                            <div class="bg-gradient-to-r from-emerald-500 to-emerald-600 text-white rounded-2xl rounded-tr-sm px-4 py-2 sm:px-5 sm:py-3 max-w-[80%] sm:max-w-sm text-sm sm:text-base shadow-lg">
                                I have fever, headache and cough.
                            </div>
                        </div>

                        <!-- AI Response -->
                        <div class="flex animate-slideInLeft">
                            <div class="bg-white/10 backdrop-blur-sm rounded-2xl rounded-tl-sm px-4 py-3 sm:px-5 sm:py-4 max-w-[90%] sm:max-w-md shadow-sm border border-white/10 w-full">
                                <div class="flex items-center gap-2 text-xs sm:text-sm font-medium text-gray-300">
                                    <span aria-hidden="true">🤖</span> <strong class="text-white">MedAware AI</strong>
                                </div>
                                <hr class="my-2 sm:my-3 border-white/10">
                                <div class="space-y-2 sm:space-y-3">
                                    <div>
                                        <p class="text-xs sm:text-sm font-medium text-gray-400">Possible Disease</p>
                                        <p class="font-bold text-white text-sm sm:text-base">Influenza</p>
                                    </div>
                                    <div>
                                        <p class="text-xs sm:text-sm font-medium text-gray-400">Risk Level</p>
                                        <span class="inline-block bg-yellow-500/20 text-yellow-300 px-2 py-1 sm:px-3 sm:py-1 rounded-full text-xs sm:text-sm font-medium border border-yellow-500/30">⚠️ Medium</span>
                                    </div>
                                    <div>
                                        <p class="text-xs sm:text-sm font-medium text-gray-400">Recommendations</p>
                                        <ul class="text-xs sm:text-sm text-gray-300 list-disc list-inside space-y-0.5 sm:space-y-1 mt-1">
                                            <li>💧 Drink plenty of water</li>
                                            <li>🛌 Take proper rest</li>
                                            <li>🏥 Consult physician if symptoms persist</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================= -->
<!-- 3D HOW IT WORKS -->
<!-- ========================= -->
<section class="py-16 md:py-24 bg-white relative" aria-label="How It Works">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="text-center max-w-3xl mx-auto">
            <span class="inline-flex items-center gap-2 bg-blue-100 text-blue-700 px-4 py-2 rounded-full font-semibold text-xs sm:text-sm border border-blue-200/50">
                <span class="w-2 h-2 bg-blue-500 rounded-full animate-pulse" aria-hidden="true"></span>
                Simple Process
            </span>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold mt-4 sm:mt-6 text-gray-800 tracking-tight">
                How <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-cyan-600 animate-gradient-3d">MedAware</span> Works
            </h2>
            <p class="mt-2 sm:mt-4 text-gray-600 text-base sm:text-lg md:text-xl">AI powered healthcare in just four simple steps.</p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8 mt-12 sm:mt-16">
            @php
            $steps = [
                ['icon' => '💬', 'number' => '1', 'title' => 'Describe Symptoms', 'desc' => 'Tell MedAware how you\'re feeling in your own words.', 'color' => 'emerald'],
                ['icon' => '🤖', 'number' => '2', 'title' => 'AI Analysis', 'desc' => 'NLP extracts symptoms and predicts possible diseases.', 'color' => 'blue'],
                ['icon' => '📊', 'number' => '3', 'title' => 'Risk Assessment', 'desc' => 'Health risk is calculated and displayed instantly.', 'color' => 'purple'],
                ['icon' => '🏥', 'number' => '4', 'title' => 'Get Help', 'desc' => 'Find nearby hospitals and book appointments.', 'color' => 'rose'],
            ];
            @endphp
            @foreach($steps as $step)
            <div class="group relative text-center perspective-500 hover:rotate-y-2 transition-all duration-500">
                <div class="relative inline-block">
                    <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-gradient-to-br from-{{ $step['color'] }}-50 to-{{ $step['color'] }}-100 flex items-center justify-center text-3xl sm:text-5xl shadow-lg group-hover:scale-110 group-hover:rotate-12 transition-transform duration-500 border border-{{ $step['color'] }}-200" aria-hidden="true">{{ $step['icon'] }}</div>
                    <div class="absolute -top-2 -right-2 w-6 h-6 sm:w-8 sm:h-8 bg-gradient-to-r from-{{ $step['color'] }}-500 to-{{ $step['color'] }}-600 text-white rounded-full flex items-center justify-center text-xs sm:text-sm font-bold shadow-lg animate-pulse" aria-hidden="true">{{ $step['number'] }}</div>
                </div>
                <h3 class="mt-4 sm:mt-6 text-lg sm:text-2xl font-bold text-gray-800 group-hover:text-{{ $step['color'] }}-600 transition-colors duration-300">{{ $step['title'] }}</h3>
                <p class="mt-2 sm:mt-3 text-gray-600 text-sm sm:text-base leading-relaxed">{{ $step['desc'] }}</p>
                <div class="mt-4 h-0.5 w-0 group-hover:w-full bg-gradient-to-r from-{{ $step['color'] }}-400 to-transparent transition-all duration-700 mx-auto" aria-hidden="true"></div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ========================= -->
<!-- ABOUT US SECTION -->
<!-- ========================= -->
<section id="about" class="py-16 md:py-24 bg-gray-50 relative" aria-label="About Us">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto">
            <span class="inline-flex items-center gap-2 bg-purple-100 text-purple-700 px-4 py-2 rounded-full font-semibold text-xs sm:text-sm border border-purple-200/50">
                <span class="w-2 h-2 bg-purple-500 rounded-full animate-pulse" aria-hidden="true"></span>
                About Us
            </span>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold mt-4 sm:mt-6 text-gray-800 tracking-tight">
                Revolutionizing <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-pink-600 animate-gradient-3d">Healthcare</span> with AI
            </h2>
        </div>

        <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 mt-12 sm:mt-16 items-center">
            <div class="perspective-1000">
                <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=600&h=400&fit=crop&crop=center" alt="About MedAware - Healthcare professionals using AI technology" class="rounded-2xl shadow-2xl w-full object-cover transform hover:rotate-y-3 hover:scale-105 transition-all duration-700" loading="lazy">
            </div>
            <div class="space-y-6">
                <h3 class="text-2xl sm:text-3xl font-bold text-gray-800">Your Trusted AI Healthcare Partner</h3>
                <p class="text-gray-600 text-base sm:text-lg leading-relaxed">
                    MedAware is an innovative AI-driven healthcare platform designed to make quality healthcare accessible to everyone. Our advanced AI technology helps users understand their symptoms, predict potential health risks, and connect with the right healthcare providers.
                </p>
                <div class="grid sm:grid-cols-2 gap-4">
                    @php
                    $aboutPoints = [
                        ['title' => 'AI-Powered', 'desc' => 'Advanced NLP and machine learning'],
                        ['title' => 'User-Centric', 'desc' => 'Designed for everyone, anywhere'],
                        ['title' => 'Secure & Private', 'desc' => 'Your health data is protected'],
                        ['title' => '24/7 Available', 'desc' => 'Healthcare assistance anytime'],
                    ];
                    @endphp
                    @foreach($aboutPoints as $point)
                    <div class="flex items-start gap-3 group hover:translate-x-1 transition-transform duration-300">
                        <span class="text-emerald-500 text-xl group-hover:scale-125 transition-transform duration-300" aria-hidden="true">✓</span>
                        <div>
                            <h4 class="font-bold text-gray-800">{{ $point['title'] }}</h4>
                            <p class="text-sm text-gray-600">{{ $point['desc'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Mission & Vision -->
        <div class="grid sm:grid-cols-2 gap-6 sm:gap-8 mt-12 sm:mt-16">
            <div class="bg-gradient-to-br from-emerald-50 to-emerald-100/30 rounded-2xl p-6 sm:p-8 border border-emerald-200/50 transform hover:-translate-y-2 hover:shadow-2xl transition-all duration-500">
                <div class="text-4xl mb-4 animate-float" aria-hidden="true">🎯</div>
                <h3 class="text-xl sm:text-2xl font-bold text-gray-800">Our Mission</h3>
                <p class="mt-3 text-gray-600 leading-relaxed">
                    To democratize healthcare by leveraging artificial intelligence, making medical insights and quality care accessible to every individual regardless of their location or background.
                </p>
            </div>
            <div class="bg-gradient-to-br from-blue-50 to-blue-100/30 rounded-2xl p-6 sm:p-8 border border-blue-200/50 transform hover:-translate-y-2 hover:shadow-2xl transition-all duration-500">
                <div class="text-4xl mb-4 animate-float-delay" aria-hidden="true">👁️</div>
                <h3 class="text-xl sm:text-2xl font-bold text-gray-800">Our Vision</h3>
                <p class="mt-3 text-gray-600 leading-relaxed">
                    A world where technology bridges the gap between patients and healthcare providers, enabling early detection, prevention, and timely treatment for all.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ========================= -->
<!-- TEAM SECTION -->
<!-- ========================= -->


<!-- ========================= -->
<!-- CONTACT SECTION -->
<!-- ========================= -->
<section id="contact" class="py-16 md:py-24 bg-gray-50 relative" aria-label="Contact Us">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
          


                <!-- Map -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-200/50 transform hover:shadow-2xl transition-all duration-500">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d29346.48880816794!2d72.532277!3d23.022505!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395e848aba5bde79%3A0x3e4f4d9d1c9d3a1f!2sAhmedabad%2C%20Gujarat!5e0!3m2!1sen!2sin!4v1700000000000" 
                        width="100%" 
                        height="250" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade"
                        title="MedAware Location Map"
                        aria-label="Map showing MedAware location in Ahmedabad">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================= -->
<!-- PROFESSIONAL FOOTER -->
<!-- ========================= -->
<footer class="bg-slate-900 text-gray-300 border-t border-slate-800" role="contentinfo">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20">
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">
            <!-- Brand -->
            <div class="sm:col-span-2 lg:col-span-1 text-center sm:text-left">
                <div class="flex items-center justify-center sm:justify-start gap-2">
                    <span class="text-3xl animate-float" aria-hidden="true">🩺</span>
                    <h2 class="text-2xl sm:text-3xl font-bold text-white">MedAware</h2>
                </div>
                <p class="mt-4 sm:mt-6 leading-relaxed text-gray-400 text-sm sm:text-base">
                    AI-Driven Public Health Chatbot for symptom analysis, disease prediction, hospital recommendations, and health tracking.
                </p>
                <div class="flex justify-center sm:justify-start gap-3 sm:gap-4 mt-4 sm:mt-6">
                    @php
                    $socialLinks = [
                        'twitter' => 'M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z',
                        'github' => 'M12 2C6.477 2 2 6.477 2 12c0 4.42 2.865 8.166 6.839 9.489.5.092.682-.217.682-.482 0-.237-.008-.866-.013-1.7-2.782.603-3.369-1.34-3.369-1.34-.454-1.156-1.11-1.462-1.11-1.462-.908-.62.069-.608.069-.608 1.003.07 1.531 1.03 1.531 1.03.892 1.529 2.341 1.087 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.11-4.555-4.943 0-1.091.39-1.984 1.03-2.682-.103-.253-.446-1.27.098-2.646 0 0 .84-.269 2.75 1.025.8-.223 1.65-.334 2.5-.334.85 0 1.7.111 2.5.334 1.91-1.294 2.75-1.025 2.75-1.025.544 1.376.201 2.393.099 2.646.64.698 1.03 1.591 1.03 2.682 0 3.841-2.337 4.687-4.565 4.935.359.309.678.919.678 1.852 0 1.336-.012 2.415-.012 2.743 0 .267.18.578.688.48C19.138 20.161 22 16.418 22 12c0-5.523-4.477-10-10-10z',
                        'instagram' => 'M12 2C6.477 2 2 6.477 2 12c0 5.523 4.477 10 10 10s10-4.477 10-10c0-5.523-4.477-10-10-10zm3.5 3.5h-7A3.5 3.5 0 005 9v6a3.5 3.5 0 003.5 3.5h7A3.5 3.5 0 0019 15V9a3.5 3.5 0 00-3.5-3.5zM12 8.5a3.5 3.5 0 110 7 3.5 3.5 0 010-7zm3.5 1.5h-1v-1h1v1z',
                        'linkedin' => 'M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z',
                    ];
                    @endphp
                    @foreach($socialLinks as $name => $path)
                    <a href="#" class="w-8 h-8 sm:w-10 sm:h-10 bg-slate-800 rounded-full flex items-center justify-center hover:bg-emerald-600 hover:-translate-y-1 transition-all duration-300" aria-label="{{ ucfirst($name) }}" rel="noopener noreferrer">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="{{ $path }}"/>
                        </svg>
                    </a>
                    @endforeach
                </div>
            </div>

            <!-- Quick Links -->
            <div class="text-center sm:text-left">
                <h3 class="text-lg sm:text-xl font-bold text-white">Quick Links</h3>
                <ul class="mt-4 sm:mt-6 space-y-2 sm:space-y-3 text-sm sm:text-base">
                    @php
                    $quickLinks = [
                        ['label' => 'Home', 'href' => '#home'],
                        ['label' => 'Features', 'href' => '#features'],
                        ['label' => 'About Us', 'href' => '#about'],
                        ['label' => 'Contact', 'href' => '#contact'],
                    ];
                    @endphp
                    @foreach($quickLinks as $link)
                    <li>
                        <a href="{{ $link['href'] }}" class="hover:text-white hover:translate-x-1 transition-all duration-300 flex items-center justify-center sm:justify-start gap-2">
                            <span class="text-emerald-500" aria-hidden="true">›</span> {{ $link['label'] }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>

            <!-- Services -->
            <div class="text-center sm:text-left">
                <h3 class="text-lg sm:text-xl font-bold text-white">Services</h3>
                <ul class="mt-4 sm:mt-6 space-y-2 sm:space-y-3 text-sm sm:text-base">
                    @foreach(['AI Chatbot', 'Disease Prediction', 'Hospital Finder', 'Appointments', 'Health Logs'] as $service)
                    <li class="flex items-center justify-center sm:justify-start gap-2 hover:translate-x-1 transition-all duration-300">
                        <span class="text-emerald-500" aria-hidden="true">•</span> {{ $service }}
                    </li>
                    @endforeach
                </ul>
            </div>

            <!-- Contact -->
            <div class="text-center sm:text-left">
                <h3 class="text-lg sm:text-xl font-bold text-white">Contact</h3>
                <div class="mt-4 sm:mt-6 space-y-3 sm:space-y-4 text-sm sm:text-base">
                    @php
                    $footerContact = [
                        ['icon' => '📍', 'text' => 'Ahmedabad, India'],
                        ['icon' => '📞', 'text' => '+91 7383481030'],
                        ['icon' => '✉', 'text' => 'support@medaware.com'],
                        ['icon' => '🕐', 'text' => '24/7 Available'],
                    ];
                    @endphp
                    @foreach($footerContact as $item)
                    <p class="flex items-center justify-center sm:justify-start gap-3 hover:translate-x-1 transition-all duration-300">
                        <span class="text-emerald-500" aria-hidden="true">{{ $item['icon'] }}</span>
                        {{ $item['text'] }}
                    </p>
                    @endforeach
                </div>
            </div>
        </div>

        <hr class="border-slate-800 my-8 sm:my-12">
        
        <!-- Footer Bottom -->
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4 text-center sm:text-left">
            <p class="text-gray-500 text-xs sm:text-sm">© {{ date('Y') }} MedAware. All Rights Reserved.</p>
            <div class="flex flex-wrap justify-center gap-4 sm:gap-6 text-xs sm:text-sm">
                @foreach(['Privacy Policy', 'Terms of Service', 'Support', 'Cookies'] as $link)
                <a href="#" class="text-gray-500 hover:text-white hover:translate-x-1 transition-all duration-300">{{ $link }}</a>
                @endforeach
            </div>
        </div>
    </div>
</footer>

<!-- ========================= -->
<!-- BACK TO TOP BUTTON -->
<!-- ========================= -->
<button id="backToTop" class="fixed bottom-6 right-6 bg-gradient-to-r from-emerald-500 to-cyan-500 hover:from-emerald-600 hover:to-cyan-600 text-white p-3 rounded-full shadow-lg transition-all duration-300 hover:scale-110 hover:rotate-12 z-50 opacity-0 invisible" aria-label="Back to top">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
    </svg>
</button>

<!-- ========================= -->
<!-- CSS ANIMATIONS -->
<!-- ========================= -->
<style>
/* 3D Transformations */
.perspective-500 {
    perspective: 500px;
}

.perspective-1000 {
    perspective: 1000px;
}

.hover\:rotate-y-2:hover {
    transform: rotateY(2deg);
}

.hover\:rotate-y-3:hover {
    transform: rotateY(3deg);
}

.hover\:rotate-y-6:hover {
    transform: rotateY(6deg);
}

.hover\:rotate-x-2:hover {
    transform: rotateX(2deg);
}

.hover\:rotate-3:hover {
    transform: rotate(3deg);
}

.hover\:-rotate-3:hover {
    transform: rotate(-3deg);
}

/* 3D Floating Animations */
@keyframes float-3d {
    0%, 100% {
        transform: translateY(0px) rotate(0deg) scale(1);
    }
    50% {
        transform: translateY(-30px) rotate(3deg) scale(1.05);
    }
}

@keyframes float-3d-delay {
    0%, 100% {
        transform: translateY(0px) rotate(0deg) scale(1);
    }
    50% {
        transform: translateY(-30px) rotate(-3deg) scale(1.05);
    }
}

@keyframes pulse-3d {
    0%, 100% {
        opacity: 0.3;
        transform: scale(1) rotate(0deg);
    }
    50% {
        opacity: 0.6;
        transform: scale(1.1) rotate(5deg);
    }
}

@keyframes gradient-3d {
    0%, 100% {
        background-position: 0% 50%;
        transform: skewX(0deg);
    }
    50% {
        background-position: 100% 50%;
        transform: skewX(2deg);
    }
}

@keyframes glow-3d {
    0%, 100% {
        box-shadow: 0 0 20px rgba(16, 185, 129, 0.2);
        transform: scale(1);
    }
    50% {
        box-shadow: 0 0 40px rgba(16, 185, 129, 0.4);
        transform: scale(1.02);
    }
}

@keyframes pulse-border {
    0%, 100% {
        border-color: rgba(16, 185, 129, 0.3);
        box-shadow: inset 0 0 50px rgba(16, 185, 129, 0.05);
    }
    50% {
        border-color: rgba(16, 185, 129, 0.6);
        box-shadow: inset 0 0 80px rgba(16, 185, 129, 0.1);
    }
}

@keyframes pulse-soft {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.05);
    }
}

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

/* Individual rotations for each medical tool */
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

.animate-float-3d {
    animation: float-3d 6s ease-in-out infinite;
}

.animate-float-3d-delay {
    animation: float-3d-delay 6s ease-in-out infinite 2s;
}

.animate-pulse-3d {
    animation: pulse-3d 4s ease-in-out infinite;
}

.animate-gradient-3d {
    background-size: 200% 200%;
    animation: gradient-3d 3s ease-in-out infinite;
}

.animate-glow-3d {
    animation: glow-3d 2s ease-in-out infinite;
}

.animate-pulse-border {
    animation: pulse-border 3s ease-in-out infinite;
}

.animate-pulse-soft {
    animation: pulse-soft 2s ease-in-out infinite;
}

/* Slide In Animations */
@keyframes slide-up {
    from {
        opacity: 0;
        transform: translateY(40px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slide-up-delay {
    from {
        opacity: 0;
        transform: translateY(40px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-slide-up {
    animation: slide-up 0.8s ease-out;
}

.animate-slide-up-delay {
    animation: slide-up-delay 0.8s ease-out 0.3s both;
}

/* Float Card */
@keyframes float-card {
    0%, 100% {
        transform: translateY(0px) rotate(0deg);
    }
    50% {
        transform: translateY(-10px) rotate(2deg);
    }
}

@keyframes float-card-delay {
    0%, 100% {
        transform: translateY(0px) rotate(0deg);
    }
    50% {
        transform: translateY(-10px) rotate(-2deg);
    }
}

.animate-float-card {
    animation: float-card 4s ease-in-out infinite;
}

.animate-float-card-delay {
    animation: float-card-delay 4s ease-in-out infinite 2s;
}

/* Particle Animation */
#particles-container canvas {
    display: block;
    width: 100%;
    height: 100%;
}

/* Glassmorphism */
.backdrop-blur-xl {
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
}

/* Responsive */
@media (max-width: 640px) {
    .perspective-500 {
        perspective: 300px;
    }
}

/* Reduced Motion */
@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
        transform: none !important;
    }
}
</style>

<!-- ========================= -->
<!-- 3D PARTICLES SCRIPT -->
<!-- ========================= -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // =====================
    // 3D PARTICLES
    // =====================
    if (document.getElementById('particles-container')) {
        const container = document.getElementById('particles-container');
        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(75, container.clientWidth / container.clientHeight, 0.1, 1000);
        const renderer = new THREE.WebGLRenderer({ 
            alpha: true, 
            antialias: true 
        });
        
        renderer.setSize(container.clientWidth, container.clientHeight);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        container.appendChild(renderer.domElement);

        // Create 3D particles
        const particlesGeometry = new THREE.BufferGeometry();
        const particlesCount = 1500;
        const posArray = new Float32Array(particlesCount * 3);
        const colorArray = new Float32Array(particlesCount * 3);
        
        for (let i = 0; i < particlesCount * 3; i += 3) {
            posArray[i] = (Math.random() - 0.5) * 20;
            posArray[i+1] = (Math.random() - 0.5) * 20;
            posArray[i+2] = (Math.random() - 0.5) * 10;
            
            // Random colors between green and cyan
            colorArray[i] = 0.1 + Math.random() * 0.3;
            colorArray[i+1] = 0.6 + Math.random() * 0.4;
            colorArray[i+2] = 0.3 + Math.random() * 0.4;
        }
        
        particlesGeometry.setAttribute('position', new THREE.BufferAttribute(posArray, 3));
        particlesGeometry.setAttribute('color', new THREE.BufferAttribute(colorArray, 3));
        
        const particlesMaterial = new THREE.PointsMaterial({
            size: 0.04,
            vertexColors: true,
            transparent: true,
            opacity: 0.6,
            blending: THREE.AdditiveBlending,
            sizeAttenuation: true
        });
        
        const particlesMesh = new THREE.Points(particlesGeometry, particlesMaterial);
        scene.add(particlesMesh);
        
        camera.position.z = 5;

        // Mouse interaction for 3D effect
        let mouseX = 0;
        let mouseY = 0;
        
        document.addEventListener('mousemove', (event) => {
            mouseX = (event.clientX / window.innerWidth - 0.5) * 2;
            mouseY = (event.clientY / window.innerHeight - 0.5) * 2;
        });

        // Animation loop
        function animate() {
            requestAnimationFrame(animate);
            
            // Smooth rotation with mouse influence
            particlesMesh.rotation.x += 0.0003 + mouseY * 0.0002;
            particlesMesh.rotation.y += 0.0003 + mouseX * 0.0002;
            
            renderer.render(scene, camera);
        }
        
        animate();

        // Resize handler
        window.addEventListener('resize', () => {
            const width = container.clientWidth;
            const height = container.clientHeight;
            camera.aspect = width / height;
            camera.updateProjectionMatrix();
            renderer.setSize(width, height);
        });
    }

    // =====================
    // BACK TO TOP BUTTON
    // =====================
    const backToTopBtn = document.getElementById('backToTop');
    let isVisible = false;

    window.addEventListener('scroll', function() {
        const scrollPosition = window.scrollY;
        const threshold = 300;

        if (scrollPosition > threshold && !isVisible) {
            backToTopBtn.classList.remove('opacity-0', 'invisible');
            backToTopBtn.classList.add('opacity-100', 'visible');
            isVisible = true;
        } else if (scrollPosition <= threshold && isVisible) {
            backToTopBtn.classList.add('opacity-0', 'invisible');
            backToTopBtn.classList.remove('opacity-100', 'visible');
            isVisible = false;
        }
    });

    backToTopBtn.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });

    // =====================
    // SMOOTH SCROLLING
    // =====================
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#' || targetId === '') return;
            
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                e.preventDefault();
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
                history.pushState(null, null, targetId);
            }
        });
    });

    console.log('🚀 MedAware 3D website loaded successfully!');
});
</script>

@endsection
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50/50 via-white to-indigo-50/30 flex items-center justify-center p-4">
    <div class="w-full max-w-5xl h-[92vh] max-h-[900px] bg-white rounded-2xl shadow-2xl border border-slate-200/60 overflow-hidden transition-all duration-300 flex flex-col">

        {{-- Header --}}
        <div class="flex-shrink-0 bg-white px-6 py-5 border-b border-slate-200/80">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span class="text-sm font-medium text-slate-500">Healthcare Assistant</span>
                            
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button onclick="clearChat()" 
                            class="text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-all p-2.5 rounded-xl text-sm font-medium flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        <span class="hidden sm:inline text-base">Clear</span>
                    </button>
                    
                </div>
            </div>
        </div>

        {{-- Chat Area --}}
        <div id="chat" class="flex-1 overflow-y-auto bg-slate-50/30 px-4 md:px-6 py-4 space-y-4 scroll-smooth">
            {{-- Messages rendered by JS --}}
        </div>

        {{-- Typing Indicator --}}
        <div id="typing" class="hidden flex-shrink-0 bg-slate-50/30 px-4 md:px-6 py-2">
            <div class="flex items-start gap-3">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-emerald-600 to-teal-700 flex items-center justify-center text-white text-sm font-bold shadow-lg shadow-emerald-500/20 flex-shrink-0">
                    AI
                </div>
                <div class="bg-white shadow-sm rounded-2xl px-4 py-2.5 border border-slate-200 flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 bg-slate-400 rounded-full animate-bounce"></span>
                    <span class="w-2.5 h-2.5 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></span>
                    <span class="w-2.5 h-2.5 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 0.4s"></span>
                </div>
            </div>
        </div>

        {{-- Input Area --}}
        <div class="flex-shrink-0 border-t border-slate-200/80 bg-white px-4 md:px-6 py-4">
            <form id="chat-form" class="relative">
                @csrf
                <input type="hidden" id="session_id" value="{{ $sessionId ?? 'session_' . Str::uuid()->toString() }}">
                <div class="flex items-end gap-2 bg-slate-50 rounded-2xl border border-slate-200 focus-within:border-emerald-500 focus-within:ring-4 focus-within:ring-emerald-500/10 transition-all p-1.5">
                    <textarea id="message" 
                              rows="1" 
                              placeholder="Describe your symptoms..." 
                              class="flex-1 bg-transparent border-0 focus:ring-0 resize-none px-3 py-2.5 text-slate-700 placeholder-slate-400 text-base min-h-[48px] max-h-28 outline-none"></textarea>
                    <button type="submit" 
                            class="bg-gradient-to-br from-emerald-600 to-teal-700 hover:from-emerald-700 hover:to-teal-800 transition-all text-white px-5 py-2.5 rounded-xl font-medium text-base flex items-center gap-2 shadow-lg shadow-emerald-500/25 hover:shadow-emerald-500/40 flex-shrink-0">
                        <span class="hidden sm:inline">Send</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                    </button>
                </div>
            </form>

            {{-- Quick Actions --}}
            <div class="flex flex-wrap gap-2 mt-3">
                <button class="quick-question px-4 py-2 rounded-full bg-slate-100 text-slate-600 text-sm font-medium hover:bg-slate-200 transition border border-slate-200 hover:border-slate-300">
                    🤒 Fever & Cough
                </button>
                <button class="quick-question px-4 py-2 rounded-full bg-slate-100 text-slate-600 text-sm font-medium hover:bg-slate-200 transition border border-slate-200 hover:border-slate-300">
                    🤕 Severe Headache
                </button>
                <button class="quick-question px-4 py-2 rounded-full bg-red-50 text-red-700 text-sm font-medium hover:bg-red-100 transition border border-red-200">
                    ❤️ Chest Pain
                </button>
                <button class="quick-question px-4 py-2 rounded-full bg-slate-100 text-slate-600 text-sm font-medium hover:bg-slate-200 transition border border-slate-200 hover:border-slate-300">
                    🌡️ Fever & Loss of Taste
                </button>
                <button class="quick-question px-4 py-2 rounded-full bg-slate-100 text-slate-600 text-sm font-medium hover:bg-slate-200 transition border border-slate-200 hover:border-slate-300">
                    🩸 High Blood Pressure
                </button>
            </div>

            {{-- Disclaimer --}}
            <p class="text-xs text-slate-400 mt-3 text-center">
                ⚕️ MedAware provides educational guidance only. Always consult a qualified healthcare professional.
            </p>
        </div>
    </div>
</div>

{{-- Clear Chat Modal --}}
<div id="clearModal" class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full mx-4 p-6 animate-fadeIn">
        <div class="text-center">
            <div class="w-16 h-16 rounded-2xl bg-red-50 flex items-center justify-center mx-auto mb-4 text-3xl">
                🗑️
            </div>
            <h3 class="text-xl font-bold text-slate-800 mb-2">Clear Chat History?</h3>
            <p class="text-base text-slate-500 mb-6">This will permanently delete all your chat messages.</p>
            <div class="flex gap-3 justify-center">
                <button onclick="closeClearModal()" 
                        class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-700 font-medium hover:bg-slate-50 transition text-base">
                    Cancel
                </button>
                <button onclick="confirmClearChat()" 
                        class="px-5 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white font-medium transition shadow-md hover:shadow-lg text-base">
                    Clear All
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: scale(0.95) translateY(10px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }
    .animate-fadeIn { animation: fadeIn 0.2s ease-out; }

    @keyframes bounce {
        0%, 60%, 100% { transform: translateY(0); }
        30% { transform: translateY(-6px); }
    }
    .animate-bounce { animation: bounce 1s ease-in-out infinite; }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.4; }
    }
    .animate-pulse { animation: pulse 1.5s ease-in-out infinite; }

    #chat::-webkit-scrollbar { width: 6px; }
    #chat::-webkit-scrollbar-track { background: transparent; }
    #chat::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 10px; }
    #chat::-webkit-scrollbar-thumb:hover { background: #9ca3af; }

    .quick-question { 
        transition: all 0.2s ease; 
        cursor: pointer; 
        white-space: nowrap; 
        user-select: none;
    }
    .quick-question:hover { 
        transform: translateY(-2px); 
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    #chat > div { animation: fadeIn 0.25s ease-out; }

    /* Message Bubbles - Professional */
    .message-bot {
        background: white;
        border: 1px solid #e9edf2;
        border-radius: 1rem;
        border-top-left-radius: 0.25rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    }

    .message-user {
        background: linear-gradient(135deg, #059669, #047857);
        color: white;
        border-radius: 1rem;
        border-top-right-radius: 0.25rem;
        box-shadow: 0 2px 12px rgba(5, 150, 105, 0.15);
    }

    /* Emergency Card */
    .emergency-card {
        background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
        border: 2px solid #dc2626;
        border-radius: 1.25rem;
        padding: 1.25rem;
        box-shadow: 0 8px 32px rgba(220, 38, 38, 0.12);
        margin-top: 0.75rem;
        position: relative;
        overflow: hidden;
    }
    
    .emergency-card::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle at 100% 0%, rgba(220, 38, 38, 0.03) 0%, transparent 70%);
        pointer-events: none;
    }

    .emergency-icon-wrapper {
        width: 3rem;
        height: 3rem;
        background: linear-gradient(135deg, #dc2626, #b91c1c);
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        box-shadow: 0 4px 16px rgba(220, 38, 38, 0.25);
        flex-shrink: 0;
        animation: pulse 2s ease-in-out infinite;
    }

    .emergency-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.75rem;
        margin: 0.75rem 0;
    }

    .emergency-item {
        background: white;
        border-radius: 0.75rem;
        padding: 0.75rem;
        text-align: center;
        border: 1px solid #fca5a5;
        transition: all 0.2s ease;
        position: relative;
        z-index: 1;
    }

    .emergency-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.08);
    }

    .emergency-number {
        font-size: 1.5rem;
        font-weight: 700;
        color: #dc2626;
        letter-spacing: -0.5px;
    }

    .emergency-label {
        font-size: 0.7rem;
        color: #6b7280;
        font-weight: 500;
        margin-top: 0.125rem;
    }

    .emergency-actions {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 0.5rem;
        margin-top: 0.75rem;
        position: relative;
        z-index: 1;
    }

    .btn-emergency {
        padding: 0.7rem 0.75rem;
        border-radius: 0.75rem;
        font-weight: 600;
        font-size: 0.75rem;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        border: none;
        cursor: pointer;
        text-decoration: none;
        position: relative;
        z-index: 1;
    }

    .btn-emergency:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
    }

    .btn-red {
        background: linear-gradient(135deg, #dc2626, #b91c1c);
        color: white;
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.25);
    }

    .btn-blue {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: white;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
    }

    .btn-purple {
        background: linear-gradient(135deg, #7c3aed, #6d28d9);
        color: white;
        box-shadow: 0 4px 12px rgba(124, 58, 237, 0.25);
    }

    .hospital-card {
        background: white;
        border-radius: 0.75rem;
        padding: 0.75rem;
        border: 1px solid #e5e7eb;
        margin-bottom: 0.5rem;
        transition: all 0.2s ease;
    }

    .hospital-card:hover {
        border-color: #d1d5db;
        box-shadow: 0 2px 8px rgba(0,0,0,0.02);
    }

    /* Info Cards */
    .info-card {
        background: #f8fafc;
        border-radius: 0.75rem;
        padding: 0.85rem 1rem;
        margin-top: 0.5rem;
        border: 1px solid #e9edf2;
        transition: all 0.2s ease;
    }

    .info-card:hover {
        border-color: #d1d5db;
        background: #fafcfd;
    }

    .risk-tag {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .risk-tag.low { background: #d1fae5; color: #065f46; }
    .risk-tag.medium { background: #fef3c7; color: #92400e; }
    .risk-tag.high { background: #fee2e2; color: #991b1b; }

    @media (max-width: 640px) {
        .emergency-card { padding: 1rem; }
        .emergency-actions { grid-template-columns: 1fr 1fr; }
        .emergency-actions .btn-purple { grid-column: span 2; }
        .emergency-grid { grid-template-columns: 1fr 1fr; }
        .emergency-icon-wrapper { width: 2.5rem; height: 2.5rem; font-size: 1.25rem; }
        .emergency-number { font-size: 1.25rem; }
        .min-h-screen { padding: 0; }
        .max-w-5xl { border-radius: 0; height: 100vh; max-height: 100vh; }
    }

    textarea::-webkit-scrollbar { width: 3px; }
    textarea::-webkit-scrollbar-track { background: transparent; }
    textarea::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 1.5px; }
</style>

<script>
document.addEventListener("DOMContentLoaded", function() {

    const form = document.getElementById("chat-form");
    const input = document.getElementById("message");
    const chat = document.getElementById("chat");
    const typing = document.getElementById("typing");
    const clearModal = document.getElementById("clearModal");
    const sessionIdInput = document.getElementById("session_id");
    let sessionId = sessionIdInput ? sessionIdInput.value : null;
    const STORAGE_KEY = 'medaware_chat_history';

    // Auto-resize textarea
    input.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = Math.min(this.scrollHeight, 112) + 'px';
    });

    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.content || 
               document.querySelector('input[name="_token"]')?.value;
    }

    function showToast(message, type) {
        type = type || 'info';
        const colors = {
            success: 'bg-emerald-500',
            error: 'bg-red-500',
            info: 'bg-blue-500',
            warning: 'bg-yellow-500'
        };
        const toast = document.createElement('div');
        toast.className = 'fixed top-4 right-4 ' + (colors[type] || 'bg-blue-500') + ' text-white px-5 py-3 rounded-xl shadow-lg text-sm font-medium z-50 transition-all duration-300 transform translate-y-0 opacity-100 max-w-sm';
        toast.textContent = message;
        document.body.appendChild(toast);
        setTimeout(function() {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(-20px)';
            setTimeout(function() { toast.remove(); }, 300);
        }, 2500);
    }

    function scrollBottom() {
        chat.scrollTop = chat.scrollHeight;
    }

    function escapeHtml(text) {
        if (!text) return '';
        var div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function formatText(text) {
        if (!text) return '';
        return text
            .replace(/\*\*(.*?)\*\*/g, '<strong class="font-semibold">$1</strong>')
            .replace(/\n/g, '<br>')
            .replace(/⚠️/g, '<span class="text-red-600 font-bold">⚠️</span>')
            .replace(/🚨/g, '<span class="text-red-600 font-bold">🚨</span>');
    }

    function getWelcomeMessage() {
        return `<div class="flex flex-col items-center justify-center py-8 md:py-12 text-center" id="welcome-message">
            <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-emerald-100 to-teal-100 flex items-center justify-center text-4xl mb-4 shadow-lg shadow-emerald-500/10">
                🩺
            </div>
            <h2 class="text-3xl md:text-4xl font-bold text-slate-800 mb-2">Welcome to MedAware</h2>
            <p class="text-base md:text-lg text-slate-500 max-w-md">Describe your symptoms naturally and I'll help you understand possible conditions.</p>
            <div class="flex flex-wrap gap-3 justify-center mt-6">
                <button class="quick-question px-5 py-2.5 rounded-full bg-emerald-50 text-emerald-700 text-sm font-medium hover:bg-emerald-100 transition border border-emerald-200">
                    🤒 I have fever
                </button>
                <button class="quick-question px-5 py-2.5 rounded-full bg-blue-50 text-blue-700 text-sm font-medium hover:bg-blue-100 transition border border-blue-200">
                    🤕 Headache
                </button>
                <button class="quick-question px-5 py-2.5 rounded-full bg-red-50 text-red-700 text-sm font-medium hover:bg-red-100 transition border border-red-200">
                    ❤️ Chest pain
                </button>
            </div>
        </div>`;
    }

    function renderUserMessage(message, save) {
        save = (save !== undefined) ? save : true;
        var msgDiv = document.createElement('div');
        msgDiv.className = 'flex justify-end';
        msgDiv.dataset.type = 'user';
        msgDiv.innerHTML = `<div class="message-user px-4 py-3 text-base max-w-[85%] md:max-w-[70%]">${escapeHtml(message)}</div>`;
        chat.appendChild(msgDiv);
        if (save) saveChatHistory();
        scrollBottom();
    }

    function createEmergencyCard() {
        return `<div class="emergency-card">
            <div class="flex items-center gap-3 mb-3">
                <div class="emergency-icon-wrapper">🚨</div>
                <div class="flex-1">
                    <h2 class="text-red-800 font-bold text-lg">HIGH RISK EMERGENCY</h2>
                    <p class="text-red-600 text-sm font-medium">Immediate medical attention required</p>
                </div>
                <div class="bg-red-600 text-white px-3 py-1 rounded-full text-xs font-bold flex items-center gap-1.5 shadow-lg shadow-red-500/20">
                    <span class="w-1.5 h-1.5 rounded-full bg-red-300 animate-pulse"></span>
                    Critical
                </div>
            </div>

            <div class="bg-white rounded-xl p-3 mb-3 border border-red-200">
                <h4 class="font-bold text-slate-800 text-sm mb-2">📞 Emergency Services</h4>
                <div class="emergency-grid">
                    <div class="emergency-item">
                        <div class="emergency-number">108</div>
                        <div class="emergency-label">🚑 Ambulance</div>
                    </div>
                    <div class="emergency-item">
                        <div class="emergency-number">112</div>
                        <div class="emergency-label">📱 All Emergencies</div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl p-3 mb-3 border border-slate-200">
                <h4 class="font-bold text-slate-800 text-sm mb-2">🏥 Nearby Hospitals</h4>
                <div class="hospital-card">
                    <div class="font-semibold text-slate-800 text-sm">AIIMS</div>
                    <div class="text-xs text-slate-500">24/7 Emergency • ICU • Trauma</div>
                    <div class="text-xs text-blue-600 font-medium mt-0.5">📞 011-26588500</div>
                </div>
                <div class="hospital-card">
                    <div class="font-semibold text-slate-800 text-sm">Apollo Hospitals</div>
                    <div class="text-xs text-slate-500">24/7 Emergency • Cardiology</div>
                    <div class="text-xs text-blue-600 font-medium mt-0.5">📞 1860-500-7788</div>
                </div>
            </div>

            <div class="emergency-actions">
                <button onclick="window.location.href='tel:108'" class="btn-emergency btn-red">🚑 Call 108</button>
                <button onclick="window.open('https://www.google.com/maps/search/hospitals+near+me','_blank')" class="btn-emergency btn-blue">📍 Find Hospital</button>
                <button onclick="window.location.href='tel:112'" class="btn-emergency btn-purple">📞 112</button>
            </div>
        </div>`;
    }

    function renderBotMessage(message, data, save) {
        save = (save !== undefined) ? save : true;
        data = data || {};

        var riskValue = data.risk || data.risk_level || '';
        var riskLower = String(riskValue).toLowerCase();
        var isEmergency = false;

        if (data.emergency === true || data.emergency === 'true' || data.emergency === 1 || data.emergency === '1') {
            if (riskLower === 'critical' || riskLower === 'high' || riskLower === 'emergency' || riskLower === 'severe' || riskLower === 'danger') {
                isEmergency = true;
            }
        }

        if (riskLower === 'critical') {
            isEmergency = true;
        }

        if (!isEmergency && message) {
            var highRiskKeywords = ['chest pain', 'heart attack', 'stroke', 'severe bleeding', 'difficulty breathing', 'shortness of breath', 'unconscious', 'can\'t breathe', 'not breathing', 'severe pain', 'call ambulance', 'immediate medical'];
            var lowerMsg = message.toLowerCase();
            for (var i = 0; i < highRiskKeywords.length; i++) {
                if (lowerMsg.indexOf(highRiskKeywords[i]) !== -1) {
                    isEmergency = true;
                    break;
                }
            }
        }

        var msgDiv = document.createElement('div');
        msgDiv.className = 'space-y-2.5';
        msgDiv.dataset.type = 'bot';
        msgDiv.dataset.message = message;
        msgDiv.dataset.data = JSON.stringify(data);

        var headerText = 'MedAware Assistant';
        var iconBg = 'bg-gradient-to-br from-emerald-600 to-teal-700';
        var headerBg = 'bg-slate-50';
        var headerColor = 'text-slate-700';
        
        if (isEmergency) {
            headerText = '🚨 HIGH RISK EMERGENCY';
            iconBg = 'bg-gradient-to-br from-red-600 to-red-700';
            headerBg = 'bg-red-50';
            headerColor = 'text-red-700';
        }

        msgDiv.innerHTML = `
            <div class="flex items-start gap-3">
                <div class="w-9 h-9 rounded-full ${iconBg} flex items-center justify-center text-white text-sm font-bold shadow-lg shadow-emerald-500/20 flex-shrink-0">AI</div>
                <div class="flex-1 message-bot overflow-hidden">
                    <div class="px-4 py-2.5 border-b ${headerBg}">
                        <h3 class="font-semibold text-sm ${headerColor}">${headerText}</h3>
                    </div>
                    <div class="px-4 py-3 text-slate-700 text-base leading-relaxed">
                        ${formatText(message)}
                    </div>
                </div>
            </div>
        `;

        var extraContent = '';

        if (isEmergency) {
            extraContent += createEmergencyCard();
        } else {
            if (data.disease && data.disease !== 'Unknown' && data.disease !== null && data.disease !== '') {
                extraContent += `
                    <div class="info-card">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-base">🩺</span>
                            <h3 class="font-semibold text-emerald-700 text-sm">Possible Condition</h3>
                        </div>
                        <div class="text-base font-bold text-slate-800">${escapeHtml(data.disease)}</div>
                        ${data.confidence ? `<div class="text-xs text-slate-500 mt-0.5">Confidence: ${data.confidence}%</div>` : ''}
                    </div>
                `;
            }

            if (data.risk || data.risk_level) {
                var riskText = data.risk || data.risk_level;
                if (typeof riskText === 'object') {
                    riskText = riskText.risk || riskText.level || riskText;
                }
                var riskLower2 = String(riskText).toLowerCase();
                var riskClass = 'low';
                var riskLabel = 'Low Risk';
                
                if (riskLower2 === 'medium' || riskLower2 === 'moderate') {
                    riskClass = 'medium';
                    riskLabel = 'Medium Risk';
                } else if (riskLower2 === 'high' || riskLower2 === 'critical' || riskLower2 === 'severe') {
                    riskClass = 'high';
                    riskLabel = '⚠️ High Risk';
                }

                extraContent += `
                    <div class="info-card">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-base">📊</span>
                            <h3 class="font-semibold text-slate-700 text-sm">Risk Assessment</h3>
                        </div>
                        <div>
                            <span class="risk-tag ${riskClass}">${riskLabel}</span>
                            <span class="text-sm text-slate-600 ml-2">${escapeHtml(riskText)}</span>
                        </div>
                    </div>
                `;
            }

            var adviceItems = data.recommendations || data.advice || [];
            if (adviceItems && adviceItems.length > 0) {
                var html = `<div class="info-card"><div class="flex items-center gap-2 mb-1.5"><span class="text-base">💊</span><h3 class="font-semibold text-emerald-700 text-sm">Recommendations</h3></div><ul class="list-disc pl-4 space-y-1 text-sm text-slate-700">`;
                for (var j = 0; j < adviceItems.length; j++) {
                    html += `<li>${escapeHtml(adviceItems[j])}</li>`;
                }
                html += `</ul></div>`;
                extraContent += html;
            }

            if (data.matched_symptoms && data.matched_symptoms.length > 0) {
                var symHtml = `<div class="info-card"><div class="flex items-center gap-2 mb-1.5"><span class="text-base">📋</span><h3 class="font-semibold text-indigo-700 text-sm">Identified Symptoms</h3></div><div class="flex flex-wrap gap-1.5">`;
                for (var k = 0; k < data.matched_symptoms.length; k++) {
                    symHtml += `<span class="bg-indigo-50 text-indigo-700 px-2.5 py-1 rounded-full text-xs font-medium border border-indigo-200">${escapeHtml(data.matched_symptoms[k])}</span>`;
                }
                symHtml += `</div></div>`;
                extraContent += symHtml;
            }

            extraContent += `
                <div class="text-xs text-slate-400 mt-2 p-2.5 bg-slate-50 rounded-lg border border-slate-200">
                    ⚕️ MedAware provides educational guidance only. Always consult a qualified healthcare professional.
                </div>
            `;
        }

        if (extraContent) {
            var extraDiv = document.createElement('div');
            extraDiv.className = 'mt-2';
            extraDiv.innerHTML = extraContent;
            msgDiv.appendChild(extraDiv);
        }

        chat.appendChild(msgDiv);
        if (save) saveChatHistory();
        scrollBottom();
    }

    function saveChatHistory() {
        var messages = [];
        var children = chat.children;
        
        for (var i = 0; i < children.length; i++) {
            var child = children[i];
            var type = child.dataset.type;
            
            if (type === 'user') {
                var text = child.querySelector('.message-user')?.textContent || '';
                messages.push({ type: 'user', content: text, timestamp: new Date().toISOString() });
            } else if (type === 'bot') {
                var messageText = child.dataset.message || '';
                var dataStr = child.dataset.data || '{}';
                var data = {};
                try { data = JSON.parse(dataStr); } catch(e) { data = {}; }
                messages.push({ type: 'bot', content: messageText, data: data, timestamp: new Date().toISOString() });
            }
        }
        
        localStorage.setItem(STORAGE_KEY, JSON.stringify(messages));
    }

    function loadChatHistory() {
        var saved = localStorage.getItem(STORAGE_KEY);
        if (!saved) return false;
        
        try {
            var messages = JSON.parse(saved);
            if (messages.length === 0) return false;
            
            chat.innerHTML = '';
            
            for (var i = 0; i < messages.length; i++) {
                var msg = messages[i];
                if (msg.type === 'user') {
                    renderUserMessage(msg.content, false);
                } else if (msg.type === 'bot') {
                    renderBotMessage(msg.content, msg.data || {}, false);
                }
            }
            
            scrollBottom();
            return true;
        } catch (e) {
            console.error('Error loading chat history:', e);
            return false;
        }
    }

    window.clearChat = function() {
        clearModal.classList.remove('hidden');
    };

    window.closeClearModal = function() {
        clearModal.classList.add('hidden');
    };

    window.confirmClearChat = function() {
        localStorage.removeItem(STORAGE_KEY);
        chat.innerHTML = getWelcomeMessage();
        closeClearModal();
        showToast('Chat cleared successfully!', 'success');
        scrollBottom();
    };

    clearModal.addEventListener('click', function(e) {
        if (e.target === clearModal) closeClearModal();
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeClearModal();
    });

    async function sendMessage(message) {
        var welcome = document.querySelector('#welcome-message');
        if (welcome) welcome.remove();

        renderUserMessage(message);
        input.value = '';
        input.style.height = 'auto';

        typing.classList.remove('hidden');
        scrollBottom();

        try {
            var csrfToken = getCsrfToken();
            if (!csrfToken) {
                throw new Error('CSRF token not found.');
            }

            var response = await fetch('/chat/analyze', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin',
                body: JSON.stringify({ message: message, session_id: sessionId })
            });

            typing.classList.add('hidden');

            if (response.status === 419) {
                showToast('Session expired. Refreshing...', 'warning');
                setTimeout(function() { location.reload(); }, 1500);
                return;
            }

            if (!response.ok) {
                throw new Error('HTTP error! status: ' + response.status);
            }

            var data = await response.json();
            
            if (data.session_id) {
                sessionId = data.session_id;
                sessionIdInput.value = sessionId;
                localStorage.setItem('medaware_session_id', sessionId);
            }

            renderBotMessage(data.reply, {
                emergency: data.emergency || false,
                risk: data.risk || data.risk_level || 'Low',
                disease: data.disease,
                confidence: data.confidence,
                recommendations: data.recommendations || data.advice || [],
                matched_symptoms: data.matched_symptoms || []
            });

        } catch (error) {
            typing.classList.add('hidden');
            console.error('Chat error:', error);
            
            var errorMsg = '⚠️ ' + error.message;
            if (error.message.indexOf('HTTP error! status: 500') !== -1) {
                errorMsg = '⚠️ Server error. Please try again.';
            } else if (error.message.indexOf('Failed to fetch') !== -1) {
                errorMsg = '⚠️ Cannot connect to server. Please check your connection.';
            }
            
            renderBotMessage(errorMsg, {
                emergency: false,
                risk: 'Low',
                recommendations: ['Check your internet connection', 'Try again later']
            });
        }
    }

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        var message = input.value.trim();
        if (message) sendMessage(message);
    });

    input.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            form.requestSubmit();
        }
    });

    document.querySelectorAll('.quick-question').forEach(function(btn) {
        btn.addEventListener('click', function() {
            input.value = btn.textContent.trim().replace(/^[^\s]+\s/, '');
            form.requestSubmit();
        });
    });

    // Initialize
    var hasHistory = loadChatHistory();
    if (!hasHistory) {
        chat.innerHTML = getWelcomeMessage();
    }
    scrollBottom();

    var savedSessionId = localStorage.getItem('medaware_session_id');
    if (savedSessionId && sessionIdInput) {
        sessionIdInput.value = savedSessionId;
        sessionId = savedSessionId;
    }
});
</script>
@endsection
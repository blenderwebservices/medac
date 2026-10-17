<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medac - Cirugía Estética de Élite en Tijuana</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --clay-bg: #f0f4f8;
            --clay-card: #ffffff;
            --clay-primary: #8da9ff;
            --clay-secondary: #ff9fb2;
            --shadow-outer: 20px 20px 40px #d1d9e6, -20px -20px 40px #ffffff;
            --shadow-inner: inset 4px 4px 8px rgba(0,0,0,0.05), inset -4px -4px 8px rgba(255,255,255,0.9);
        }

        body {
            font-family: 'Quicksand', sans-serif;
            background-color: var(--clay-bg);
            color: #4a5568;
            scroll-behavior: smooth;
        }

        .clay-card {
            background: var(--clay-card);
            border-radius: 40px;
            box-shadow: var(--shadow-outer);
            border: 8px solid #ffffff;
            transition: transform 0.3s ease;
        }

        .clay-card:hover {
            transform: translateY(-5px);
        }

        .clay-button {
            background: var(--clay-primary);
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            box-shadow: 8px 8px 16px rgba(141, 169, 255, 0.4), 
                        inset 4px 4px 6px rgba(255, 255, 255, 0.4);
            border: 2px solid rgba(255, 255, 255, 0.2);
            font-weight: bold;
            transition: all 0.2s ease;
        }

        .clay-button:active {
            box-shadow: inset 4px 4px 8px rgba(0,0,0,0.1);
            transform: scale(0.98);
        }

        .clay-input {
            background: #f8fafc;
            border-radius: 20px;
            box-shadow: var(--shadow-inner);
            border: none;
            padding: 12px 20px;
            outline: none;
            width: 100%;
        }

        .hero-gradient {
            background: linear-gradient(135deg, #e0e7ff 0%, #fef2f2 100%);
        }

        /* Chatbot Styles */
        #chatbot-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
        }

        .chat-window {
            width: 320px;
            height: 450px;
            display: none;
            flex-direction: column;
            overflow: hidden;
        }

        .chat-messages {
            flex-grow: 1;
            overflow-y: auto;
            padding: 15px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .msg {
            padding: 10px 15px;
            border-radius: 18px;
            max-width: 80%;
            font-size: 0.9rem;
        }

        .msg-bot {
            background: var(--clay-primary);
            color: white;
            align-self: flex-start;
            box-shadow: 4px 4px 8px rgba(0,0,0,0.05);
        }

        .msg-user {
            background: #e2e8f0;
            color: #4a5568;
            align-self: flex-end;
        }

        .ai-badge {
            background: linear-gradient(45deg, #8da9ff, #ff9fb2);
            color: white;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: bold;
        }

        .diagnosis-step {
            display: none;
        }
        .diagnosis-step.active {
            display: block;
        }

        /* High-Tech Surgical Monitor & Fluorescent Telemetry */
        @keyframes pulseGlow {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.55; transform: scale(0.96); }
        }
        @keyframes scanbeam {
            0% { top: 0%; opacity: 0.85; }
            50% { opacity: 1; }
            100% { top: 100%; opacity: 0.85; }
        }
        @keyframes ecgLoop {
            0% { stroke-dashoffset: 600; }
            100% { stroke-dashoffset: 0; }
        }
        @keyframes radarPulse {
            0% { transform: scale(0.85); opacity: 0.8; }
            50% { transform: scale(1.15); opacity: 0.25; }
            100% { transform: scale(0.85); opacity: 0.8; }
        }
        @keyframes reticleRotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .monitor-chassis {
            background: radial-gradient(circle at 50% 15%, #111827 0%, #050811 100%);
            border: 4px solid #1f293d;
            box-shadow: 
                0 30px 70px -15px rgba(0, 0, 0, 0.7),
                inset 0 2px 4px rgba(255, 255, 255, 0.12),
                inset 0 -2px 4px rgba(0, 0, 0, 0.6),
                0 0 35px rgba(6, 182, 212, 0.18);
            border-radius: 28px;
            position: relative;
        }

        .monitor-screen {
            background: #020617;
            border-radius: 18px;
            box-shadow: inset 0 0 30px rgba(0, 0, 0, 0.9), inset 0 0 10px rgba(6, 182, 212, 0.2);
            position: relative;
            overflow: hidden;
        }

        .monitor-scanlines {
            background: repeating-linear-gradient(
                0deg,
                rgba(0, 0, 0, 0.22) 0px,
                rgba(0, 0, 0, 0.22) 1px,
                transparent 1px,
                transparent 3px
            );
            pointer-events: none;
        }

        .monitor-vignette {
            background: radial-gradient(ellipse at center, transparent 45%, rgba(2, 6, 23, 0.75) 100%);
            pointer-events: none;
        }

        .monitor-laser {
            position: absolute;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, transparent 0%, rgba(0, 255, 136, 0.3) 15%, #00ff88 50%, rgba(0, 229, 255, 0.9) 75%, transparent 100%);
            box-shadow: 0 0 14px #00ff88, 0 0 28px #00e5ff;
            animation: scanbeam 4.5s ease-in-out infinite;
            pointer-events: none;
            z-index: 25;
        }

        /* Fluorescent Glowing Typography & Meters */
        .neon-green {
            color: #00ff88;
            text-shadow: 0 0 8px rgba(0, 255, 136, 0.7), 0 0 16px rgba(0, 255, 136, 0.3);
        }
        .neon-cyan {
            color: #00e5ff;
            text-shadow: 0 0 8px rgba(0, 229, 255, 0.7), 0 0 16px rgba(0, 229, 255, 0.3);
        }
        .neon-amber {
            color: #ffb703;
            text-shadow: 0 0 8px rgba(255, 183, 3, 0.7), 0 0 16px rgba(255, 183, 3, 0.3);
        }
        .neon-magenta {
            color: #ff007f;
            text-shadow: 0 0 8px rgba(255, 0, 127, 0.7), 0 0 16px rgba(255, 0, 127, 0.3);
        }

        .hud-glass-badge {
            background: rgba(8, 15, 29, 0.78);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(0, 229, 255, 0.25);
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.4), inset 0 0 8px rgba(0, 229, 255, 0.1);
        }

        .hud-glass-badge-green {
            background: rgba(6, 26, 18, 0.82);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(0, 255, 136, 0.35);
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.4), inset 0 0 8px rgba(0, 255, 136, 0.12);
        }

        .hud-corner-bracket {
            position: absolute;
            width: 14px;
            height: 14px;
            pointer-events: none;
            z-index: 20;
        }

        .ecg-path {
            stroke-dasharray: 600;
            animation: ecgLoop 3s linear infinite;
        }

        .pulse-live-dot {
            animation: pulseGlow 1.4s ease-in-out infinite;
        }

        .pulse-heart-icon {
            animation: pulseGlow 0.85s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        .rot-reticle {
            animation: reticleRotate 18s linear infinite;
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="p-6">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <div class="text-3xl font-bold text-indigo-600">Medac</div>
            <div class="hidden md:flex gap-8 font-semibold">
                <a href="#inicio" class="hover:text-indigo-500">Inicio</a>
                <a href="#diagnostico" class="hover:text-indigo-500 text-indigo-600">Evaluador IA</a>
                <a href="#ia" class="hover:text-indigo-500">IA Insights</a>
                <a href="#servicios" class="hover:text-indigo-500">Servicios</a>
                <a href="#contacto" class="hover:text-indigo-500">Contacto</a>
                <a href="/admin" class="text-pink-500 hover:text-pink-400 font-bold">Admin Backend</a>
            </div>
            <button class="clay-button hidden md:block">Agendar Cita</button>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="inicio" class="py-12 px-6 hero-gradient overflow-hidden">
        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12 items-center">
            <div class="space-y-6">
                <h1 class="text-5xl md:text-6xl font-bold leading-tight">
                    Tu mejor versión, esculpida por <span class="text-indigo-500">expertos.</span>
                </h1>
                <p class="text-xl text-gray-600">
                    Ubicados en el corazón de Tijuana, Medac combina tecnología de vanguardia con el arte de la estética.
                </p>
                <div class="clay-card p-6 border-l-8 border-indigo-400 bg-white/50">
                    <p class="italic text-gray-700">
                        "En Medac encontré la confianza y el profesionalismo que un campeón busca. Su atención es de clase mundial."
                    </p>
                    <div class="mt-4 flex items-center gap-3">
                        <div class="w-12 h-12 bg-gray-300 rounded-full flex items-center justify-center font-bold text-white bg-indigo-400">JCC</div>
                        <div>
                            <p class="font-bold">Julio César Chávez</p>
                            <p class="text-sm text-gray-500">Leyenda del Boxeo & Cliente Medac</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Medical Vision Monitor Gallery with Fluorescent Metrics -->
            <div class="relative w-full">
                <!-- Ambient Glow behind Monitor -->
                <div class="absolute -inset-2 bg-gradient-to-r from-teal-500/20 via-indigo-500/20 to-pink-500/20 rounded-3xl blur-2xl opacity-75"></div>

                <!-- Monitor Outer Chassis -->
                <div class="monitor-chassis p-3 sm:p-4 text-white relative z-10">
                    <!-- Top Bezel / Header Bar -->
                    <div class="flex items-center justify-between px-2 pb-3 border-b border-slate-800/80 text-[11px] font-mono tracking-wider">
                        <!-- Left Status & REC -->
                        <div class="flex items-center gap-2">
                            <span class="flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-red-950/80 border border-red-500/50 text-red-400 font-bold">
                                <span class="w-2 h-2 rounded-full bg-red-500 pulse-live-dot"></span>
                                REC • EN VIVO
                            </span>
                            <span class="hidden sm:inline-block text-slate-400">
                                CH-<span id="monitor-ch-num" class="text-cyan-300 font-bold">01</span>
                            </span>
                        </div>

                        <!-- Center Title / Brand -->
                        <div class="flex items-center gap-1.5 font-bold tracking-widest text-slate-300 text-xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-cyan-400 pulse-live-dot"></span>
                            <span>MEDAC BIO-VISION<sup class="text-[9px] text-cyan-400">™</sup></span>
                            <span class="hidden md:inline text-[10px] text-slate-500">// CLINICAL HUD</span>
                        </div>

                        <!-- Right Live Telemetry Timecode -->
                        <div class="flex items-center gap-2">
                            <span class="hidden sm:inline-block px-1.5 py-0.5 rounded bg-slate-900 border border-emerald-500/40 text-emerald-400 text-[10px]">
                                SYNC 99.8%
                            </span>
                            <span id="monitor-timecode" class="text-emerald-400 font-bold">00:00:00:00</span>
                        </div>
                    </div>

                    <!-- Screen Area -->
                    <div class="monitor-screen mt-3 w-full aspect-[4/3] sm:aspect-[16/11] relative select-none group">
                        <!-- Corner HUD Brackets -->
                        <div class="hud-corner-bracket top-2.5 left-2.5 border-t-2 border-l-2 border-emerald-400/80"></div>
                        <div class="hud-corner-bracket top-2.5 right-2.5 border-t-2 border-r-2 border-emerald-400/80"></div>
                        <div class="hud-corner-bracket bottom-2.5 left-2.5 border-b-2 border-l-2 border-emerald-400/80"></div>
                        <div class="hud-corner-bracket bottom-2.5 right-2.5 border-b-2 border-r-2 border-emerald-400/80"></div>

                        <!-- Scanlines & Vignette Layers -->
                        <div class="monitor-scanlines absolute inset-0 z-20"></div>
                        <div class="monitor-vignette absolute inset-0 z-20"></div>
                        <div id="monitor-laser-line" class="monitor-laser"></div>

                        <!-- Active Image Slides (Crossfade Container) -->
                        <div id="monitor-slide-container" class="relative w-full h-full overflow-hidden bg-black">
                            <!-- Populated dynamically via JS -->
                        </div>

                        <!-- Floating HUD Overlay Over Image -->
                        <div class="absolute inset-0 z-30 pointer-events-none p-3 sm:p-4 flex flex-col justify-between">
                            <!-- Top HUD Strip -->
                            <div class="flex justify-between items-start gap-2">
                                <!-- Procedure Info Badge -->
                                <div class="hud-glass-badge rounded-xl px-3 py-1.5 max-w-[70%] border-l-4 border-l-cyan-400">
                                    <div class="flex items-center gap-1.5 text-[9px] uppercase tracking-wider text-cyan-300 font-mono">
                                        <span class="w-1.5 h-1.5 rounded-full bg-cyan-400 animate-ping"></span>
                                        <span id="hud-category">QUIRÓFANO INTELIGENTE</span>
                                    </div>
                                    <h4 id="hud-title" class="text-xs sm:text-sm font-bold text-white tracking-wide truncate">
                                        Cirugía de Alta Especialidad
                                    </h4>
                                    <p id="hud-desc" class="text-[10px] text-slate-300 hidden sm:block truncate">
                                        Precisión quirúrgica guiada por tecnología avanzada
                                    </p>
                                </div>

                                <!-- Top Right Precision Badge -->
                                <div class="hud-glass-badge-green rounded-xl px-2.5 py-1.5 text-right font-mono">
                                    <div class="text-[9px] uppercase tracking-wider text-emerald-400/80">PRECISIÓN ÓPTIMA</div>
                                    <div id="hud-metric-main" class="text-xs sm:text-sm font-bold neon-green">99.8%</div>
                                    <div id="hud-metric-sub" class="text-[9px] text-emerald-300/80 font-mono">ESTABLE</div>
                                </div>
                            </div>

                            <!-- Center Biometric Reticle / Crosshair Overlay -->
                            <div class="relative w-full flex-grow flex items-center justify-center my-1 pointer-events-none">
                                <div class="relative flex items-center justify-center">
                                    <!-- Rotating cyber ring -->
                                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full border border-dashed border-cyan-400/40 rot-reticle flex items-center justify-center"></div>
                                    <!-- Inner pulsing ring -->
                                    <div class="absolute w-10 h-10 sm:w-12 sm:h-12 rounded-full border border-emerald-400/60" style="animation: radarPulse 2.5s infinite;"></div>
                                    <!-- Center Crosshair -->
                                    <div class="absolute text-cyan-300 font-mono text-[10px] font-bold">
                                        +
                                    </div>
                                    <!-- Reticle Coordinates -->
                                    <div class="absolute -bottom-5 text-[8px] font-mono text-cyan-300/80 tracking-widest whitespace-nowrap bg-black/60 px-1.5 py-0.5 rounded border border-cyan-500/30">
                                        LOCK: <span id="hud-coords">32.5149° N, 117.0382° W</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Bottom HUD Telemetry Strip (Vitals & ECG) -->
                            <div class="space-y-1.5">
                                <!-- Dynamic Metrics Grid -->
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-1.5 text-center font-mono">
                                    <!-- Metric 1: BPM with Heartbeat -->
                                    <div class="hud-glass-badge rounded-lg p-1 sm:p-1.5 flex items-center justify-between px-2">
                                        <div class="flex items-center gap-1">
                                            <span class="text-rose-500 pulse-heart-icon text-xs">♥</span>
                                            <span class="text-[9px] text-slate-400">PULSO</span>
                                        </div>
                                        <span id="hud-bpm" class="text-xs font-bold neon-green">74 BPM</span>
                                    </div>

                                    <!-- Metric 2: SpO2 -->
                                    <div class="hud-glass-badge rounded-lg p-1 sm:p-1.5 flex items-center justify-between px-2">
                                        <span class="text-[9px] text-slate-400">SpO2</span>
                                        <span id="hud-spo2" class="text-xs font-bold neon-cyan">99%</span>
                                    </div>

                                    <!-- Metric 3: Custom 1 -->
                                    <div class="hud-glass-badge rounded-lg p-1 sm:p-1.5 flex items-center justify-between px-2">
                                        <span id="hud-custom1-lbl" class="text-[9px] text-slate-400 truncate">PRESIÓN</span>
                                        <span id="hud-custom1-val" class="text-xs font-bold neon-amber truncate">120/80</span>
                                    </div>

                                    <!-- Metric 4: Custom 2 -->
                                    <div class="hud-glass-badge rounded-lg p-1 sm:p-1.5 flex items-center justify-between px-2">
                                        <span id="hud-custom2-lbl" class="text-[9px] text-slate-400 truncate">CAMPO</span>
                                        <span id="hud-custom2-val" class="text-xs font-bold neon-magenta truncate">ESTÉRIL</span>
                                    </div>
                                </div>

                                <!-- ECG Rhythm Pulse Bar -->
                                <div class="hud-glass-badge-green rounded-lg px-2.5 py-1 flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-1.5 text-[9px] font-mono text-emerald-400 shrink-0">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 pulse-live-dot"></span>
                                        <span>ECG LIVE</span>
                                    </div>
                                    <!-- Animated ECG SVG -->
                                    <div class="flex-grow h-4 overflow-hidden relative">
                                        <svg class="w-full h-full" viewBox="0 0 400 30" preserveAspectRatio="none">
                                            <path class="ecg-path" fill="none" stroke="#00ff88" stroke-width="1.8" 
                                                  d="M0,15 L40,15 L50,15 L55,4 L62,26 L68,10 L75,18 L80,15 L140,15 L150,15 L155,4 L162,26 L168,10 L175,18 L180,15 L240,15 L250,15 L255,4 L262,26 L268,10 L275,18 L280,15 L340,15 L350,15 L355,4 L362,26 L368,10 L375,18 L380,15 L400,15" />
                                        </svg>
                                    </div>
                                    <div class="text-[9px] font-mono text-emerald-300 font-bold shrink-0">
                                        RITMO SINUSAL
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Left / Right Navigation Touch Overlays -->
                        <button onclick="prevMonitorSlide()" aria-label="Foto anterior" 
                                class="absolute left-2 top-1/2 -translate-y-1/2 z-40 w-9 h-9 rounded-full bg-black/60 hover:bg-cyan-500/30 text-white flex items-center justify-center border border-cyan-500/40 opacity-0 group-hover:opacity-100 transition duration-200">
                            <svg class="w-5 h-5 text-cyan-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        </button>
                        <button onclick="nextMonitorSlide()" aria-label="Siguiente foto" 
                                class="absolute right-2 top-1/2 -translate-y-1/2 z-40 w-9 h-9 rounded-full bg-black/60 hover:bg-cyan-500/30 text-white flex items-center justify-center border border-cyan-500/40 opacity-0 group-hover:opacity-100 transition duration-200">
                            <svg class="w-5 h-5 text-cyan-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>
                    </div>

                    <!-- Auto-Rotation Laser Progress Bar -->
                    <div class="w-full bg-slate-900 h-1.5 rounded-full mt-2 overflow-hidden border border-slate-800">
                        <div id="monitor-progress-bar" class="h-full bg-gradient-to-r from-emerald-400 via-cyan-400 to-indigo-500 w-0 transition-all duration-100 shadow-[0_0_8px_#00ff88]"></div>
                    </div>

                    <!-- Monitor Control Deck / Channel Switcher -->
                    <div class="mt-3 pt-2.5 border-t border-slate-800/80 flex flex-wrap items-center justify-between gap-2 text-xs font-mono">
                        <!-- Channel Selector Buttons (CH-01 to CH-06) -->
                        <div class="flex items-center gap-1.5 overflow-x-auto py-1 max-w-full" id="monitor-channel-buttons">
                            <!-- Populated with mini channel buttons via JS -->
                        </div>

                        <!-- Quick Action Toggles -->
                        <div class="flex items-center gap-2 ml-auto">
                            <!-- Toggle Scanline Laser -->
                            <button id="btn-toggle-scan" onclick="toggleMonitorScanner()" title="Activar/Desactivar escáner láser"
                                    class="px-2.5 py-1 rounded-lg bg-slate-900 hover:bg-slate-800 border border-cyan-500/40 text-cyan-300 text-[10px] flex items-center gap-1 transition">
                                <span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span>
                                <span>LÁSER HUD</span>
                            </button>
                            <!-- Play / Pause Auto Scan -->
                            <button id="btn-toggle-play" onclick="toggleMonitorAutoPlay()" title="Pausar / Reanudar rotación automática"
                                    class="px-2.5 py-1 rounded-lg bg-slate-900 hover:bg-slate-800 border border-slate-700 text-slate-300 hover:text-emerald-300 text-[10px] flex items-center gap-1 transition">
                                <span id="play-icon-dot" class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                <span id="play-btn-text">PAUSAR</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- AI Diagnostic Tool (NEW SECTION) -->
    <section id="diagnostico" class="py-20 px-6 bg-indigo-50/50">
        <div class="max-w-4xl mx-auto text-center">
            <div class="mb-4">
                <span class="ai-badge">MEDAC AI SCANNER</span>
            </div>
            <h2 class="text-4xl font-bold mb-4">¿Es momento de un cambio?</h2>
            <p class="text-gray-600 mb-10">Realiza nuestro test rápido procesado por IA para recibir una recomendación preliminar.</p>
            
            <div class="clay-card p-10 bg-white text-left max-w-2xl mx-auto">
                <div id="diag-container">
                    <!-- Step 1 -->
                    <div id="step-1" class="diagnosis-step active space-y-6">
                        <h3 class="text-xl font-bold">1. ¿Qué tan satisfecho/a estás con tu imagen actual?</h3>
                        <div class="grid grid-cols-5 gap-2">
                            <button onclick="saveAnswer(1, 1)" class="p-4 bg-gray-100 rounded-2xl hover:bg-indigo-100 transition">1</button>
                            <button onclick="saveAnswer(1, 3)" class="p-4 bg-gray-100 rounded-2xl hover:bg-indigo-100 transition">3</button>
                            <button onclick="saveAnswer(1, 5)" class="p-4 bg-gray-100 rounded-2xl hover:bg-indigo-100 transition">5</button>
                            <button onclick="saveAnswer(1, 8)" class="p-4 bg-gray-100 rounded-2xl hover:bg-indigo-100 transition">8</button>
                            <button onclick="saveAnswer(1, 10)" class="p-4 bg-gray-100 rounded-2xl hover:bg-indigo-100 transition">10</button>
                        </div>
                        <p class="text-xs text-gray-400">Siendo 1 "Muy insatisfecho" y 10 "Totalmente conforme".</p>
                    </div>

                    <!-- Step 2 -->
                    <div id="step-2" class="diagnosis-step space-y-6">
                        <h3 class="text-xl font-bold">2. ¿Cuál es tu principal área de interés?</h3>
                        <div class="grid grid-cols-1 gap-3">
                            <button onclick="saveAnswer(2, 'rostro')" class="clay-input text-left hover:bg-indigo-50">Rostro (Nariz, mentón, párpados)</button>
                            <button onclick="saveAnswer(2, 'cuerpo')" class="clay-input text-left hover:bg-indigo-50">Cuerpo (Abdomen, glúteos, contorno)</button>
                            <button onclick="saveAnswer(2, 'piel')" class="clay-input text-left hover:bg-indigo-50">Piel (Arrugas, manchas, firmeza)</button>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div id="step-3" class="diagnosis-step space-y-6">
                        <h3 class="text-xl font-bold">3. ¿Tu objetivo es por salud funcional o estética pura?</h3>
                        <div class="grid grid-cols-1 gap-3">
                            <button onclick="saveAnswer(3, 'ambos')" class="clay-input text-left hover:bg-indigo-50">Ambas (Ej: Respirar mejor y verse mejor)</button>
                            <button onclick="saveAnswer(3, 'estetica')" class="clay-input text-left hover:bg-indigo-50">Estética (Mejorar armonía visual)</button>
                        </div>
                    </div>

                    <!-- Result Loading -->
                    <div id="diag-loading" class="diagnosis-step text-center space-y-6">
                        <div class="animate-pulse flex flex-col items-center">
                            <div class="w-16 h-16 bg-indigo-200 rounded-full mb-4"></div>
                            <h3 class="text-xl font-bold">Analizando perfil antropométrico...</h3>
                            <p class="text-gray-500">Nuestra IA está cruzando tus datos con estándares de armonía áurea.</p>
                        </div>
                    </div>

                    <!-- Final Result -->
                    <div id="diag-result" class="diagnosis-step space-y-6 text-center">
                        <div id="result-icon" class="text-5xl mb-4">🩺</div>
                        <h3 id="result-title" class="text-2xl font-bold">Cargando...</h3>
                        <p id="result-text" class="text-gray-600 italic">Procesando recomendación...</p>
                        <div class="p-4 bg-indigo-50 rounded-3xl border-2 border-dashed border-indigo-200">
                            <p class="text-sm font-bold text-indigo-700" id="result-tag"></p>
                        </div>
                        <button onclick="location.href='#contacto'" class="clay-button w-full">Hablar con un cirujano real</button>
                        <button onclick="resetDiag()" class="text-sm text-gray-400 underline">Reiniciar evaluador</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- AI Results Section -->
    <section id="ia" class="py-20 px-6">
        <div class="max-w-4xl mx-auto text-center">
            <span class="ai-badge mb-4 inline-block">NUEVA FUNCIÓN</span>
            <h2 class="text-4xl font-bold mb-8">Análisis Predictivo Medac IA</h2>
            <div class="clay-card p-8 bg-white">
                <div id="ai-loading" class="space-y-4">
                    <p class="text-gray-500">Procesando datos de satisfacción regional...</p>
                    <div class="w-full bg-gray-100 rounded-full h-4 overflow-hidden">
                        <div id="ai-progress" class="bg-indigo-400 h-full transition-all duration-1000" style="width: 0%"></div>
                    </div>
                </div>
                <div id="ai-result" class="hidden space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="p-4 bg-indigo-50 rounded-3xl">
                            <p class="text-3xl font-bold text-indigo-600">99.8%</p>
                            <p class="text-xs font-semibold">Precisión Quirúrgica</p>
                        </div>
                        <div class="p-4 bg-pink-50 rounded-3xl">
                            <p class="text-3xl font-bold text-pink-500">Top 1</p>
                            <p class="text-xs font-semibold">Tijuana Medical Center</p>
                        </div>
                        <div class="p-4 bg-green-50 rounded-3xl">
                            <p class="text-3xl font-bold text-green-500">10/10</p>
                            <p class="text-xs font-semibold">Índice de Confianza IA</p>
                        </div>
                    </div>
                    <p class="text-gray-700 leading-relaxed text-lg">
                        <strong>Resultado de la Inteligencia Artificial:</strong> Nuestro algoritmo ha analizado más de 5,000 procedimientos estéticos en la zona norte de México. Medac destaca como la opción con menor tasa de re-intervención y mayor índice de armonía facial post-operatoria. La presencia de clientes de alto perfil como J.C. Chávez valida estadísticamente nuestra excelencia en resultados de alto impacto.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Services -->
    <section id="servicios" class="py-20 px-6 bg-white/30">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-4xl font-bold text-center mb-12">Nuestras Especialidades</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="clay-card p-8 text-center space-y-4">
                    <div class="text-4xl">✨</div>
                    <h3 class="text-xl font-bold">Rinoplastia</h3>
                    <p class="text-gray-500">Armonía perfecta para tu perfil con técnicas de mínima invasión.</p>
                </div>
                <div class="clay-card p-8 text-center space-y-4">
                    <div class="text-4xl">💆‍♀️</div>
                    <h3 class="text-xl font-bold">Rejuvenecimiento</h3>
                    <p class="text-gray-500">Tratamientos láser y quirúrgicos para detener el paso del tiempo.</p>
                </div>
                <div class="clay-card p-8 text-center space-y-4">
                    <div class="text-4xl">🏋️‍♂️</div>
                    <h3 class="text-xl font-bold">Contorno Corporal</h3>
                    <p class="text-gray-500">Lipoescultura de alta definición para atletas y pacientes exigentes.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer / Contact -->
    <footer id="contacto" class="py-20 px-6 bg-indigo-900 text-white mt-12 rounded-t-[60px]">
        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12">
            <div>
                <h2 class="text-3xl font-bold mb-6">Medac Tijuana</h2>
                <p class="mb-8 opacity-80 italic">Donde los campeones vienen a perfeccionar su imagen.</p>
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <span>📞</span>
                        <span>+52 664 123 4567 (Dato Inventado)</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span>📧</span>
                        <span>hola@medac-inventado.com (Dato Inventado)</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span>📍</span>
                        <span>Zona Río, Tijuana, B.C., México.</span>
                    </div>
                </div>
            </div>
            <div class="clay-card p-8 bg-white/10 text-white backdrop-blur-md border-white/20">
                <h3 class="text-xl font-bold mb-4 text-white">Solicita una valoración</h3>
                <form class="space-y-4">
                    <input type="text" placeholder="Tu Nombre" class="w-full clay-input bg-white/20 text-white placeholder-white/60">
                    <input type="email" placeholder="Email" class="w-full clay-input bg-white/20 text-white placeholder-white/60">
                    <button type="button" class="clay-button w-full">Enviar Solicitud</button>
                </form>
            </div>
        </div>
        <div class="text-center mt-20 opacity-50 text-sm">
            &copy; 2026 Medac Clínica de Salud Privada. Sitio web prototipo / MVP.
        </div>
    </footer>

    <!-- Chatbot -->
    <div id="chatbot-container">
        <div id="chat-window" class="chat-window clay-card bg-white p-2">
            <div class="bg-indigo-500 p-4 text-white font-bold rounded-t-3xl flex justify-between">
                <span>Asistente Medac</span>
                <button onclick="toggleChat()">✕</button>
            </div>
            <div id="chat-messages" class="chat-messages">
                <div class="msg msg-bot">¡Hola! Soy el asistente virtual de Medac. ¿En qué puedo orientarte hoy sobre nuestra clínica?</div>
            </div>
            <div class="p-2 flex gap-2 border-t">
                <input type="text" id="chat-input" class="clay-input flex-grow text-sm" placeholder="Escribe tu duda...">
                <button onclick="sendMessage()" class="bg-indigo-500 text-white px-3 rounded-full">➜</button>
            </div>
        </div>
        <button onclick="toggleChat()" class="clay-button !p-4 !rounded-full text-2xl shadow-2xl mt-4 ml-auto block">
            💬
        </button>
    </div>

    <script>
        // AI Animation Logic (Results Section)
        window.addEventListener('DOMContentLoaded', () => {
            const progress = document.getElementById('ai-progress');
            const loadingText = document.getElementById('ai-loading');
            const resultDiv = document.getElementById('ai-result');
            
            let width = 0;
            const interval = setInterval(() => {
                if (width >= 100) {
                    clearInterval(interval);
                    loadingText.classList.add('hidden');
                    resultDiv.classList.remove('hidden');
                } else {
                    width += 5;
                    progress.style.width = width + '%';
                }
            }, 100);
        });

        // Diagnostic Logic
        let currentStep = 1;
        let answers = {};

        function saveAnswer(step, value) {
            answers[step] = value;
            document.getElementById(`step-${step}`).classList.remove('active');
            
            if (step < 3) {
                currentStep++;
                document.getElementById(`step-${currentStep}`).classList.add('active');
            } else {
                showLoading();
            }
        }

        function showLoading() {
            document.getElementById('diag-loading').classList.add('active');
            setTimeout(processDiagnosis, 2000);
        }

        function processDiagnosis() {
            document.getElementById('diag-loading').classList.remove('active');
            document.getElementById('diag-result').classList.add('active');
            
            const title = document.getElementById('result-title');
            const text = document.getElementById('result-text');
            const tag = document.getElementById('result-tag');
            const icon = document.getElementById('result-icon');

            // Logic simulation
            if (answers[1] <= 4) {
                icon.textContent = "🚀";
                title.textContent = "Recomendación: Candidato Ideal";
                text.textContent = "Nuestra IA detecta que tu nivel de insatisfacción está impactando tu bienestar. Un procedimiento en el " + answers[2] + " podría transformar significativamente tu calidad de vida.";
                tag.textContent = "PRIORIDAD ALTA: Agenda Valoración";
            } else if (answers[1] >= 8) {
                icon.textContent = "✨";
                title.textContent = "Recomendación: Perfeccionamiento";
                text.textContent = "Cuentas con una base estética muy sólida. Sugerimos tratamientos no invasivos de mantenimiento para el " + answers[2] + " en lugar de cirugía mayor.";
                tag.textContent = "OPCIÓN SUGERIDA: Tratamiento Bio-estimulador";
            } else {
                icon.textContent = "⚖️";
                title.textContent = "Recomendación: Evaluación Mixta";
                text.textContent = "Existe un balance entre tu estado actual y tus metas. Una intervención enfocada en la armonía del " + answers[2] + " es viable, especialmente por tus objetivos " + answers[3] + ".";
                tag.textContent = "RECOMENDACIÓN: Consulta Informativa";
            }
        }

        function resetDiag() {
            document.getElementById('diag-result').classList.remove('active');
            document.getElementById('step-1').classList.add('active');
            currentStep = 1;
            answers = {};
        }

        // Chatbot Logic
        const chatInput = document.getElementById('chat-input');
        const chatMessages = document.getElementById('chat-messages');
        const chatWindow = document.getElementById('chat-window');

        const knowledgeBase = [
            { keywords: ['chavez', 'boxeador', 'julio'], response: "Efectivamente, Julio César Chávez es uno de nuestros pacientes más destacados. Él confía en Medac por nuestra discreción y resultados de alta calidad." },
            { keywords: ['donde', 'ubicacion', 'tijuana', 'direccion'], response: "Estamos ubicados en la zona más exclusiva de Tijuana, cerca de la Zona Río. Puedes encontrarnos fácilmente desde San Diego o cualquier punto de la ciudad." },
            { keywords: ['servicios', 'hacen', 'cirugia', 'procedimientos'], response: "Ofrecemos Rinoplastia, Liposucción HD, Rejuvenecimiento facial, Botox y rellenos. Todos con tecnología de vanguardia." },
            { keywords: ['costo', 'precio', 'cuanto'], response: "Cada paciente es único. Te invitamos a una valoración presencial para darte un presupuesto exacto. ¿Te gustaría agendar?" },
            { keywords: ['hola', 'buenos', 'tardes'], response: "¡Hola! Bienvenido a Medac. ¿En qué podemos ayudarte hoy?" }
        ];

        function toggleChat() {
            chatWindow.style.display = chatWindow.style.display === 'flex' ? 'none' : 'flex';
        }

        function sendMessage() {
            const text = chatInput.value.trim().toLowerCase();
            if (!text) return;

            const userMsg = document.createElement('div');
            userMsg.className = 'msg msg-user';
            userMsg.textContent = chatInput.value;
            chatMessages.appendChild(userMsg);
            chatInput.value = '';

            setTimeout(() => {
                const botMsg = document.createElement('div');
                botMsg.className = 'msg msg-bot';
                
                let found = knowledgeBase.find(kb => kb.keywords.some(k => text.includes(k)));
                botMsg.textContent = found ? found.response : "Lo siento, no tengo esa información exacta. Te sugiero llamar a nuestro teléfono inventado para más detalles.";
                
                chatMessages.appendChild(botMsg);
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }, 600);
        }

        chatInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') sendMessage();
        });

        // ==========================================
        // Medac Surgical Vision Monitor Gallery Logic
        // ==========================================
        const monitorFeeds = [
            {
                ch: "01",
                label: "QUIRÓFANO",
                src: "/docs/img/jafar-ahmed-E285pJbC4uE-unsplash.jpg",
                fallbackSrc: "docs/img/jafar-ahmed-E285pJbC4uE-unsplash.jpg",
                category: "QUIRÓFANO INTELIGENTE • ALTA ESPECIALIDAD",
                title: "Cirugía Plástica & Reconstructiva",
                desc: "Monitorización de campo estéril con navegación guiada por IA",
                metricMain: "99.9%",
                metricSub: "ALTA PRECISIÓN",
                bpm: 72,
                spo2: "99%",
                custom1Lbl: "PRESIÓN",
                custom1Val: "120/80",
                custom2Lbl: "CAMPO OR",
                custom2Val: "ESTÉRIL",
                coords: "LAT 32.5149° N • LON 117.0382° W"
            },
            {
                ch: "02",
                label: "PERFILOMETRÍA",
                src: "/docs/img/icons8-team-y2T5hT7pWx4-unsplash.jpg",
                fallbackSrc: "docs/img/icons8-team-y2T5hT7pWx4-unsplash.jpg",
                category: "BIOMETRÍA FACIAL 3D • PERFILOMETRÍA",
                title: "Escultura Facial & Definición de Perfil",
                desc: "Análisis computarizado de ángulo nasolabial y plano de Ricketts",
                metricMain: "98.9%",
                metricSub: "SIMETRÍA ÁUREA",
                bpm: 75,
                spo2: "99%",
                custom1Lbl: "NASOLABIAL",
                custom1Val: "104.2°",
                custom2Lbl: "PLANO E",
                custom2Val: "+1.2mm",
                coords: "3D-GRID: X:482 Y:290 Z:+12"
            },
            {
                ch: "03",
                label: "DERMO-ESCULTURA",
                src: "/docs/img/karelys-ruiz-PqyzuzFiQfY-unsplash.jpg",
                fallbackSrc: "docs/img/karelys-ruiz-PqyzuzFiQfY-unsplash.jpg",
                category: "MICRO-ESCULTURA DERMO-ESTÉTICA",
                title: "Protocolo de Precisión Phiacademy",
                desc: "Micro-pigmentación dérmica y contorno facial milimétrico",
                metricMain: "99.4%",
                metricSub: "MICROCUT 0.25mm",
                bpm: 71,
                spo2: "100%",
                custom1Lbl: "PROFUNDIDAD",
                custom1Val: "0.25 mm",
                custom2Lbl: "TISULAR",
                custom2Val: "+46.8%",
                coords: "VECTOR: CHEEK-R α:34.2°"
            },
            {
                ch: "04",
                label: "FOTÓNICA",
                src: "/docs/img/karelys-ruiz-rYardnw9lno-unsplash.jpg",
                fallbackSrc: "docs/img/karelys-ruiz-rYardnw9lno-unsplash.jpg",
                category: "TERAPIA FOTÓNICA & OZONO",
                title: "Bio-Estimulación Facial de Alta Frecuencia",
                desc: "Oxigenación celular inducida por descarga controlada de ozono",
                metricMain: "97.8%",
                metricSub: "FOTORREGENERACIÓN",
                bpm: 74,
                spo2: "99%",
                custom1Lbl: "FRECUENCIA",
                custom1Val: "145 kHz",
                custom2Lbl: "DENSIDAD",
                custom2Val: "3.4 J/cm²",
                coords: "HF-SENSOR: 12.8 MHz ACTIVO"
            },
            {
                ch: "05",
                label: "PEELING CELULAR",
                src: "/docs/img/kimia-kazemi-RbIcMsh0NSk-unsplash.jpg",
                fallbackSrc: "docs/img/kimia-kazemi-RbIcMsh0NSk-unsplash.jpg",
                category: "PEELING QUÍMICO & REGENERACIÓN",
                title: "Matriz Bioactiva de Hidratación Profunda",
                desc: "Renovación epidérmica controlada con agentes dermatológicos puros",
                metricMain: "99.2%",
                metricSub: "BARRERA LIPÍDICA",
                bpm: 69,
                spo2: "99%",
                custom1Lbl: "pH DERMIS",
                custom1Val: "5.4 pH",
                custom2Lbl: "ABSORCIÓN",
                custom2Val: "99.2%",
                coords: "BIO-ASSAY: MATRIX L-04"
            },
            {
                ch: "06",
                label: "BIO-LIFTING",
                src: "/docs/img/kimia-kazemi-Xxs9WvkUPLo-unsplash.jpg",
                fallbackSrc: "docs/img/kimia-kazemi-Xxs9WvkUPLo-unsplash.jpg",
                category: "BIO-LIFTING TISULAR & BIOMATERIALES",
                title: "Reticulación de Ácido Hialurónico",
                desc: "Armonización volumétrica y estimulación de fibroblastos",
                metricMain: "98.5%",
                metricSub: "VOLUMEN ÓPTIMO",
                bpm: 73,
                spo2: "100%",
                custom1Lbl: "RETICULACIÓN",
                custom1Val: "24 mg/ml",
                custom2Lbl: "RATIO ÁUREO",
                custom2Val: "1.618 φ",
                coords: "LIP-CONTOUR: CAD-CAM v2.1"
            }
        ];

        let currentMonitorIdx = 0;
        let monitorAutoPlay = true;
        let monitorProgress = 0;
        const monitorSlideDuration = 4800; // ms per slide
        const progressIntervalTime = 100;
        let progressTimer = null;
        let timecodeTimer = null;
        let isLaserActive = true;

        function initMonitorGallery() {
            const slideContainer = document.getElementById('monitor-slide-container');
            const channelButtonsContainer = document.getElementById('monitor-channel-buttons');
            if (!slideContainer || !channelButtonsContainer) return;

            slideContainer.innerHTML = '';
            channelButtonsContainer.innerHTML = '';

            monitorFeeds.forEach((feed, idx) => {
                // Slide Image element
                const slideDiv = document.createElement('div');
                slideDiv.id = `monitor-slide-${idx}`;
                slideDiv.className = `absolute inset-0 w-full h-full transition-all duration-700 ease-out transform ${
                    idx === 0 ? 'opacity-100 scale-100 z-10' : 'opacity-0 scale-105 z-0'
                }`;
                
                const img = document.createElement('img');
                img.src = feed.src;
                img.alt = feed.title;
                img.className = 'w-full h-full object-cover filter brightness-[0.88] contrast-[1.08] saturate-[1.08]';
                img.onerror = () => { img.src = feed.fallbackSrc; };
                slideDiv.appendChild(img);

                // Dark gradient overlay inside slide to ensure text readability
                const gradOverlay = document.createElement('div');
                gradOverlay.className = 'absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/25 to-slate-950/65 pointer-events-none';
                slideDiv.appendChild(gradOverlay);

                slideContainer.appendChild(slideDiv);

                // Channel button
                const btn = document.createElement('button');
                btn.id = `monitor-btn-${idx}`;
                btn.onclick = () => selectMonitorSlide(idx);
                btn.className = `px-2 py-1 rounded text-[10px] font-mono border transition flex items-center gap-1 shrink-0 ${
                    idx === 0 
                    ? 'bg-cyan-950/80 border-cyan-400 text-cyan-300 font-bold shadow-[0_0_10px_rgba(6,182,212,0.4)]' 
                    : 'bg-slate-900/80 border-slate-700 text-slate-400 hover:text-slate-200 hover:border-slate-500'
                }`;
                btn.innerHTML = `<span class="w-1.5 h-1.5 rounded-full ${idx === 0 ? 'bg-cyan-400' : 'bg-slate-600'}"></span> CH-${feed.ch}`;
                channelButtonsContainer.appendChild(btn);
            });

            updateMonitorHUD(0);
            startMonitorProgress();
            startTimecode();

            // Pause auto play on hover over monitor screen
            const screen = document.querySelector('.monitor-screen');
            if (screen) {
                screen.addEventListener('mouseenter', () => {
                    pauseMonitorProgress();
                });
                screen.addEventListener('mouseleave', () => {
                    resumeMonitorProgress();
                });
            }
        }

        function updateMonitorHUD(idx) {
            const feed = monitorFeeds[idx];
            if (!feed) return;

            const chNumEl = document.getElementById('monitor-ch-num');
            if (chNumEl) chNumEl.textContent = feed.ch;

            const catEl = document.getElementById('hud-category');
            if (catEl) catEl.textContent = feed.category;

            const titleEl = document.getElementById('hud-title');
            if (titleEl) titleEl.textContent = feed.title;

            const descEl = document.getElementById('hud-desc');
            if (descEl) descEl.textContent = feed.desc;

            const metricMainEl = document.getElementById('hud-metric-main');
            if (metricMainEl) metricMainEl.textContent = feed.metricMain;

            const metricSubEl = document.getElementById('hud-metric-sub');
            if (metricSubEl) metricSubEl.textContent = feed.metricSub;

            const bpmEl = document.getElementById('hud-bpm');
            if (bpmEl) {
                const bpmJitter = feed.bpm + Math.floor(Math.random() * 3) - 1;
                bpmEl.textContent = `${bpmJitter} BPM`;
            }

            const spo2El = document.getElementById('hud-spo2');
            if (spo2El) spo2El.textContent = feed.spo2;

            const c1Lbl = document.getElementById('hud-custom1-lbl');
            const c1Val = document.getElementById('hud-custom1-val');
            if (c1Lbl) c1Lbl.textContent = feed.custom1Lbl;
            if (c1Val) c1Val.textContent = feed.custom1Val;

            const c2Lbl = document.getElementById('hud-custom2-lbl');
            const c2Val = document.getElementById('hud-custom2-val');
            if (c2Lbl) c2Lbl.textContent = feed.custom2Lbl;
            if (c2Val) c2Val.textContent = feed.custom2Val;

            const coordsEl = document.getElementById('hud-coords');
            if (coordsEl) coordsEl.textContent = feed.coords;

            // Update channel button styles
            monitorFeeds.forEach((_, i) => {
                const btn = document.getElementById(`monitor-btn-${i}`);
                if (!btn) return;
                const dot = btn.querySelector('span');
                if (i === idx) {
                    btn.className = 'px-2 py-1 rounded text-[10px] font-mono border transition flex items-center gap-1 shrink-0 bg-cyan-950/80 border-cyan-400 text-cyan-300 font-bold shadow-[0_0_10px_rgba(6,182,212,0.4)]';
                    if (dot) dot.className = 'w-1.5 h-1.5 rounded-full bg-cyan-400';
                } else {
                    btn.className = 'px-2 py-1 rounded text-[10px] font-mono border transition flex items-center gap-1 shrink-0 bg-slate-900/80 border-slate-700 text-slate-400 hover:text-slate-200 hover:border-slate-500';
                    if (dot) dot.className = 'w-1.5 h-1.5 rounded-full bg-slate-600';
                }
            });
        }

        function selectMonitorSlide(idx) {
            if (idx === currentMonitorIdx) return;
            const prevSlide = document.getElementById(`monitor-slide-${currentMonitorIdx}`);
            const nextSlide = document.getElementById(`monitor-slide-${idx}`);

            if (prevSlide) {
                prevSlide.className = 'absolute inset-0 w-full h-full transition-all duration-700 ease-out transform opacity-0 scale-105 z-0';
            }
            if (nextSlide) {
                nextSlide.className = 'absolute inset-0 w-full h-full transition-all duration-700 ease-out transform opacity-100 scale-100 z-10';
            }

            currentMonitorIdx = idx;
            updateMonitorHUD(idx);
            resetMonitorProgress();
        }

        function nextMonitorSlide() {
            const nextIdx = (currentMonitorIdx + 1) % monitorFeeds.length;
            selectMonitorSlide(nextIdx);
        }

        function prevMonitorSlide() {
            const prevIdx = (currentMonitorIdx - 1 + monitorFeeds.length) % monitorFeeds.length;
            selectMonitorSlide(prevIdx);
        }

        function startMonitorProgress() {
            if (progressTimer) clearInterval(progressTimer);
            monitorProgress = 0;
            progressTimer = setInterval(() => {
                if (!monitorAutoPlay) return;
                monitorProgress += progressIntervalTime;
                const pct = Math.min((monitorProgress / monitorSlideDuration) * 100, 100);
                const bar = document.getElementById('monitor-progress-bar');
                if (bar) bar.style.width = `${pct}%`;

                if (monitorProgress >= monitorSlideDuration) {
                    monitorProgress = 0;
                    nextMonitorSlide();
                }
            }, progressIntervalTime);
        }

        function resetMonitorProgress() {
            monitorProgress = 0;
            const bar = document.getElementById('monitor-progress-bar');
            if (bar) bar.style.width = '0%';
        }

        let isMonitorHovered = false;
        function pauseMonitorProgress() {
            isMonitorHovered = true;
        }

        function resumeMonitorProgress() {
            isMonitorHovered = false;
        }

        function toggleMonitorAutoPlay() {
            monitorAutoPlay = !monitorAutoPlay;
            const textEl = document.getElementById('play-btn-text');
            const dotEl = document.getElementById('play-icon-dot');
            if (monitorAutoPlay) {
                if (textEl) textEl.textContent = 'PAUSAR';
                if (dotEl) dotEl.className = 'w-1.5 h-1.5 rounded-full bg-emerald-400';
            } else {
                if (textEl) textEl.textContent = 'REANUDAR';
                if (dotEl) dotEl.className = 'w-1.5 h-1.5 rounded-full bg-amber-400';
            }
        }

        function toggleMonitorScanner() {
            const laser = document.getElementById('monitor-laser-line');
            if (!laser) return;
            isLaserActive = !isLaserActive;
            laser.style.display = isLaserActive ? 'block' : 'none';
            const btn = document.getElementById('btn-toggle-scan');
            if (btn) {
                btn.classList.toggle('border-cyan-400', isLaserActive);
                btn.classList.toggle('text-cyan-300', isLaserActive);
            }
        }

        function startTimecode() {
            let frames = 14;
            const tcEl = document.getElementById('monitor-timecode');
            if (!tcEl) return;
            timecodeTimer = setInterval(() => {
                const now = new Date();
                frames = (frames + 1) % 30;
                const hh = String(now.getHours()).padStart(2, '0');
                const mm = String(now.getMinutes()).padStart(2, '0');
                const ss = String(now.getSeconds()).padStart(2, '0');
                const ff = String(frames).padStart(2, '0');
                tcEl.textContent = `${hh}:${mm}:${ss}:${ff}`;
            }, 33);
        }

        document.addEventListener('DOMContentLoaded', () => {
            initMonitorGallery();
        });
    </script>
</body>
</html>

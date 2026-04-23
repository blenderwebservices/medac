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
            <div class="relative">
                <div class="clay-card w-full aspect-square flex items-center justify-center p-4 bg-indigo-50">
                    <div class="text-center">
                        <svg class="w-24 h-24 mx-auto text-indigo-200" fill="currentColor" viewBox="0 0 20 20"><path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"></path></svg>
                        <p class="mt-4 font-semibold text-indigo-400 uppercase tracking-widest">Excelencia Quirúrgica</p>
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
    </script>
</body>
</html>

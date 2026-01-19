<!-- header.php: Contiene Head, Nav y Hero Section -->
<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portafolio Multimedia | PHP Dynamic</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@300;400;600&display=swap" rel="stylesheet">
    
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        bg: '#212121', 
                        'neu-light': '#2b2b2b',
                        'neu-dark': '#171717', 
                        accent: '#06b6d4', 
                        'accent-dim': 'rgba(6, 182, 212, 0.1)',
                        success: '#00d26a',
                        error: '#f70059'
                    },
                    fontFamily: {
                        mono: ['"Fira Code"', 'monospace'],
                    },
                    boxShadow: {
                        'neu-out': '-8px -8px 16px #2b2b2b, 8px 8px 16px #171717',
                        'neu-out-sm': '-4px -4px 8px #2b2b2b, 4px 4px 8px #171717',
                        'neu-in': 'inset -8px -8px 16px #2b2b2b, inset 8px 8px 16px #171717',
                        'neu-in-sm': 'inset -4px -4px 8px #2b2b2b, inset 4px 4px 8px #171717',
                    },
                    animation: {
                        'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    }
                }
            }
        }
    </script>

    <style>
        body { background-color: #212121; color: #e5e5e5; }
        .glitch-wrapper { position: relative; display: inline-block; }
        .glitch { position: relative; color: #fff; font-weight: 700; }
        .glitch::before, .glitch::after {
            content: attr(data-text); position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: #212121;
        }
        .glitch::before {
            left: 2px; text-shadow: -1px 0 #06b6d4; clip: rect(24px, 550px, 90px, 0); animation: glitch-anim-2 3s infinite linear alternate-reverse;
        }
        .glitch::after {
            left: -2px; text-shadow: -1px 0 #ff00c1; clip: rect(85px, 550px, 140px, 0); animation: glitch-anim 2.5s infinite linear alternate-reverse;
        }
        @keyframes glitch-anim { 0% { clip: rect(10px, 9999px, 30px, 0); } 100% { clip: rect(70px, 9999px, 30px, 0); } }
        @keyframes glitch-anim-2 { 0% { clip: rect(60px, 9999px, 10px, 0); } 100% { clip: rect(20px, 9999px, 60px, 0); } }
        .glitch-hover:hover .glitch::before, .glitch-hover:hover .glitch::after { display: block; }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #212121; }
        ::-webkit-scrollbar-thumb { background: #2b2b2b; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #06b6d4; }
    </style>
</head>
<body class="font-mono antialiased overflow-x-hidden">

    <!-- NAV -->
    <nav class="fixed top-0 w-full z-50 bg-bg/90 backdrop-blur-sm border-b border-white/5">
        <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="text-accent font-bold text-xl tracking-tighter">&lt;DEV/EDIT&gt;</div>
            <div class="hidden md:flex space-x-8 text-sm text-gray-400">
                <a href="#reel" class="hover:text-accent transition-colors">REEL</a>
                <a href="#skills" class="hover:text-accent transition-colors">STACK</a>
                <a href="#projects" class="hover:text-accent transition-colors">PROYECTOS</a>
                <a href="#contact" class="hover:text-accent transition-colors">CONTACTO</a>
            </div>
        </div>
    </nav>

    <!-- HEADER / HERO -->
    <header class="min-h-screen flex flex-col items-center justify-center relative px-6 pt-16">
        <div class="text-center space-y-6 max-w-4xl z-10">
            <p class="text-accent tracking-[0.2em] text-sm animate-pulse-slow">ESTABLISHING CONNECTION...</p>
            
            <div class="glitch-wrapper glitch-hover cursor-default py-4">
                <h1 class="glitch text-5xl md:text-7xl lg:text-8xl font-bold uppercase tracking-tight" data-text="MARIANO_FERNANDEZ">
                    MARIANO_FERNANDEZ
                </h1>
            </div>

            <h2 class="text-xl md:text-2xl text-gray-400 font-light">
                <span class="text-accent">></span> Editor Multimedia & Artista Visual
            </h2>

            <div class="flex flex-col md:flex-row gap-6 mt-12 justify-center">
                <a href="#reel" class="group relative inline-flex items-center justify-center px-8 py-4 text-sm font-bold text-gray-300 transition-all duration-200 bg-bg rounded-xl shadow-neu-out hover:text-accent active:shadow-neu-in active:translate-y-1">
                    <i class="ph ph-play-circle text-xl mr-2"></i>
                    VER DEMO REEL
                </a>
                
                <a href="#contact" class="group relative inline-flex items-center justify-center px-8 py-4 text-sm font-bold text-gray-300 transition-all duration-200 bg-bg rounded-xl shadow-neu-out hover:text-accent active:shadow-neu-in active:translate-y-1">
                    <i class="ph ph-paper-plane-tilt text-xl mr-2"></i>
                    INICIAR PROYECTO
                </a>
            </div>
        </div>
        <!-- Background Blobs -->
        <div class="absolute top-1/4 left-10 w-24 h-24 bg-accent/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-1/4 right-10 w-64 h-64 bg-accent/5 rounded-full blur-3xl"></div>
    </header>
<?php
// 1. Incluimos la lógica (siempre primero para que las variables existan antes de cargar la vista)
require_once 'data.php';

// 2. Incluimos la cabecera (HTML head, Nav y Hero)
include 'header.php';
?>

    <!-- REEL SECTION (DYNAMIC) -->
    <section id="reel" class="py-24 px-6 relative">
        <div class="max-w-6xl mx-auto">
            <div class="flex items-center gap-4 mb-12">
                <div class="w-2 h-2 rounded-full bg-accent animate-pulse"></div>
                <h3 class="text-2xl font-bold text-gray-300">01. DEMO REEL_SYSTEM</h3>
                <div class="h-px bg-gray-800 flex-grow ml-4"></div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Main Player -->
                <div class="lg:col-span-2">
                    <div class="bg-bg rounded-2xl p-4 shadow-neu-out border border-white/5 h-full flex flex-col">
                        <div class="text-xs text-accent mb-2 font-bold tracking-widest flex justify-between">
                            <span>PLAYING: <?php echo $activeReel['title']; ?></span>
                            <span>[<?php echo $activeReel['type']; ?>]</span>
                        </div>
                        <div class="rounded-xl overflow-hidden shadow-neu-in bg-black aspect-video relative group w-full">
                            <iframe
                                class="w-full h-full"
                                src="https://www.youtube.com/embed/<?php echo $activeReel['video_id']; ?>?rel=0&showinfo=0"
                                title="YouTube video player"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen>
                            </iframe>
                        </div>
                        <div class="mt-4 p-4 rounded-xl bg-neu-dark/50 border border-white/5">
                            <p class="text-gray-400 text-sm">
                                <span class="text-accent">></span> <?php echo $activeReel['desc']; ?>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Playlist Selector -->
                <div class="lg:col-span-1 flex flex-col gap-4">
                    <h4 class="text-sm font-bold text-gray-500 tracking-wider mb-2">AVAILABLE_FILES //</h4>

                    <?php foreach ($reels as $reel): ?>
                        <a href="?reel=<?php echo $reel['id']; ?>#reel" class="block group">
                            <div class="p-4 rounded-xl transition-all duration-300 border border-transparent
                                <?php echo ($currentReelIndex === $reel['id'])
                                    ? 'bg-bg shadow-neu-in border-accent/20'
                                    : 'bg-bg shadow-neu-out hover:shadow-neu-out-sm hover:border-accent/10'; ?>">

                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-xs font-bold <?php echo ($currentReelIndex === $reel['id']) ? 'text-accent' : 'text-gray-500 group-hover:text-gray-300'; ?>">
                                        FILE_0<?php echo $reel['id'] + 1; ?>
                                    </span>
                                    <?php if($currentReelIndex === $reel['id']): ?>
                                        <div class="w-2 h-2 rounded-full bg-accent animate-pulse"></div>
                                    <?php endif; ?>
                                </div>
                                <h5 class="text-sm font-bold text-gray-300 group-hover:text-white transition-colors">
                                    <?php echo $reel['title']; ?>
                                </h5>
                                <p class="text-[10px] text-gray-600 mt-1 uppercase tracking-wider">
                                    <?php echo $reel['type']; ?>
                                </p>
                            </div>
                        </a>
                    <?php endforeach; ?>

                    <div class="mt-auto p-4 rounded-xl bg-bg shadow-neu-out text-center border border-white/5 opacity-60">
                         <i class="ph ph-warning-circle text-2xl text-yellow-500 mb-2"></i>
                         <p class="text-[10px] text-gray-500">Selecciona un archivo para cargarlo en el buffer principal.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SKILLS SECTION -->
    <section id="skills" class="py-24 px-6 bg-bg">
        <div class="max-w-5xl mx-auto">
            <div class="flex items-center gap-4 mb-12">
                <div class="w-2 h-2 rounded-full bg-accent animate-pulse"></div>
                <h3 class="text-2xl font-bold text-gray-300">02. SOFTWARE_STACK</h3>
                <div class="h-px bg-gray-800 flex-grow ml-4"></div>
            </div>
            <div class="flex flex-wrap gap-6 justify-center md:justify-start">
                <!-- Stack Items (Static) -->
                <div class="group cursor-default flex items-center justify-center w-32 h-32 bg-bg rounded-2xl shadow-neu-out hover:shadow-neu-out-sm transition-all duration-300 active:shadow-neu-in">
                    <div class="text-center">
                        <i class="ph ph-monitor-play text-4xl text-gray-500 group-hover:text-[#9999FF] transition-colors mb-2"></i>
                        <p class="text-xs font-bold text-gray-400 group-hover:text-white">PREMIERE</p>
                    </div>
                </div>
                <div class="group cursor-default flex items-center justify-center w-32 h-32 bg-bg rounded-2xl shadow-neu-out hover:shadow-neu-out-sm transition-all duration-300 active:shadow-neu-in">
                    <div class="text-center">
                        <i class="ph ph-magic-wand text-4xl text-gray-500 group-hover:text-[#DDA0DD] transition-colors mb-2"></i>
                        <p class="text-xs font-bold text-gray-400 group-hover:text-white">AFTER FX</p>
                    </div>
                </div>
                <div class="group cursor-default flex items-center justify-center w-32 h-32 bg-bg rounded-2xl shadow-neu-out hover:shadow-neu-out-sm transition-all duration-300 active:shadow-neu-in">
                    <div class="text-center">
                        <i class="ph ph-aperture text-4xl text-gray-500 group-hover:text-[#ff6b6b] transition-colors mb-2"></i>
                        <p class="text-xs font-bold text-gray-400 group-hover:text-white">DAVINCI</p>
                    </div>
                </div>
                <div class="group cursor-default flex items-center justify-center w-32 h-32 bg-bg rounded-2xl shadow-neu-out hover:shadow-neu-out-sm transition-all duration-300 active:shadow-neu-in">
                    <div class="text-center">
                        <i class="ph ph-paint-brush-broad text-4xl text-gray-500 group-hover:text-[#4facfe] transition-colors mb-2"></i>
                        <p class="text-xs font-bold text-gray-400 group-hover:text-white">PHOTOSHOP</p>
                    </div>
                </div>
                 <div class="group cursor-default flex items-center justify-center w-32 h-32 bg-bg rounded-2xl shadow-neu-out hover:shadow-neu-out-sm transition-all duration-300 active:shadow-neu-in">
                    <div class="text-center">
                        <i class="ph ph-speaker-high text-4xl text-gray-500 group-hover:text-[#00c9a7] transition-colors mb-2"></i>
                        <p class="text-xs font-bold text-gray-400 group-hover:text-white">AUDITION</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PROJECTS SECTION -->
    <section id="projects" class="py-24 px-6">
        <div class="max-w-6xl mx-auto">
            <div class="flex items-center gap-4 mb-12">
                <div class="w-2 h-2 rounded-full bg-accent animate-pulse"></div>
                <h3 class="text-2xl font-bold text-gray-300">03. ARCHIVE_PROJECTS (BLOG)</h3>
                <div class="h-px bg-gray-800 flex-grow ml-4"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                <?php foreach ($blogPosts as $post): ?>
                <article class="bg-bg rounded-2xl p-5 shadow-neu-out hover:shadow-neu-out-sm transition-all duration-300 group flex flex-col h-full">
                    <div class="rounded-lg h-48 bg-gray-800 shadow-neu-in overflow-hidden relative mb-5">
                        <img src="<?php echo $post['image']; ?>" alt="<?php echo $post['title']; ?>" class="w-full h-full object-cover opacity-60 group-hover:opacity-100 group-hover:scale-110 transition-all duration-700 grayscale group-hover:grayscale-0">
                        <div class="absolute top-2 right-2 bg-black/70 backdrop-blur-sm px-2 py-1 rounded text-[10px] text-accent font-bold border border-accent/20">
                            <?php echo $post['date']; ?>
                        </div>
                    </div>
                    <div class="flex flex-col flex-grow justify-between">
                        <div>
                            <span class="text-accent text-xs font-bold tracking-wider block mb-1"><?php echo $post['category']; ?></span>
                            <h4 class="text-white text-lg font-bold group-hover:text-accent transition-colors"><?php echo $post['title']; ?></h4>
                            <p class="text-gray-500 text-sm mt-3 leading-relaxed">
                                <?php echo $post['excerpt']; ?>
                            </p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-white/5 flex justify-between items-center">
                            <span class="text-[10px] text-gray-600">READ_LOG_ENTRY >></span>
                            <button class="w-8 h-8 rounded-full bg-bg shadow-neu-out flex items-center justify-center text-gray-400 hover:text-accent active:shadow-neu-in transition-all">
                                <i class="ph ph-arrow-up-right font-bold text-sm"></i>
                            </button>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- CONTACT SECTION -->
    <section id="contact" class="py-24 px-6 mb-20">
        <div class="max-w-2xl mx-auto">
            <div class="flex items-center gap-4 mb-12">
                <div class="w-2 h-2 rounded-full bg-accent animate-pulse"></div>
                <h3 class="text-2xl font-bold text-gray-300">04. SEND_DATA</h3>
                <div class="h-px bg-gray-800 flex-grow ml-4"></div>
            </div>

            <!-- Feedback Message (Utiliza $formStatus de data.php) -->
            <?php if ($formStatus === 'success'): ?>
                <div class="mb-8 p-4 rounded-xl bg-bg border border-green-500/30 shadow-neu-in flex items-center gap-4 animate-pulse">
                    <i class="ph ph-check-circle text-2xl text-green-500"></i>
                    <div>
                        <h4 class="text-green-500 font-bold text-sm">TRANSMISSION COMPLETE</h4>
                        <p class="text-gray-400 text-xs">Los datos han sido recibidos correctamente en el servidor.</p>
                    </div>
                </div>
            <?php elseif ($formStatus === 'error'): ?>
                <div class="mb-8 p-4 rounded-xl bg-bg border border-red-500/30 shadow-neu-in flex items-center gap-4">
                    <i class="ph ph-warning text-2xl text-red-500"></i>
                    <div>
                        <h4 class="text-red-500 font-bold text-sm">ERROR IN TRANSMISSION</h4>
                        <p class="text-gray-400 text-xs">Por favor complete todos los campos requeridos.</p>
                    </div>
                </div>
            <?php elseif ($formStatus === 'error_email'): ?>
                <div class="mb-8 p-4 rounded-xl bg-bg border border-red-500/30 shadow-neu-in flex items-center gap-4">
                    <i class="ph ph-warning text-2xl text-red-500"></i>
                    <div>
                        <h4 class="text-red-500 font-bold text-sm">ERROR IN TRANSMISSION</h4>
                        <p class="text-gray-400 text-xs">El formato del correo electrónico no es válido.</p>
                    </div>
                </div>
            <?php elseif ($formStatus === 'error_csrf'): ?>
                <div class="mb-8 p-4 rounded-xl bg-bg border border-red-500/30 shadow-neu-in flex items-center gap-4">
                    <i class="ph ph-warning text-2xl text-red-500"></i>
                    <div>
                        <h4 class="text-red-500 font-bold text-sm">SECURITY ERROR</h4>
                        <p class="text-gray-400 text-xs">Token de seguridad inválido. Por favor recarga la página.</p>
                    </div>
                </div>
            <?php endif; ?>

            <form method="POST" action="#contact" class="space-y-8 bg-bg p-8 rounded-3xl shadow-neu-out">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <div class="space-y-2">
                    <label class="text-xs text-accent font-bold ml-2">UID_NAME</label>
                    <input type="text" name="name" placeholder="Tu Nombre" class="w-full bg-bg rounded-xl px-6 py-4 text-gray-300 shadow-neu-in focus:outline-none focus:ring-1 focus:ring-accent/50 transition-all placeholder-gray-600">
                </div>
                <div class="space-y-2">
                    <label class="text-xs text-accent font-bold ml-2">COMMS_EMAIL</label>
                    <input type="email" name="email" placeholder="correo@ejemplo.com" class="w-full bg-bg rounded-xl px-6 py-4 text-gray-300 shadow-neu-in focus:outline-none focus:ring-1 focus:ring-accent/50 transition-all placeholder-gray-600">
                </div>
                <div class="space-y-2">
                    <label class="text-xs text-accent font-bold ml-2">DATA_MESSAGE</label>
                    <textarea name="message" rows="5" placeholder="Detalles del proyecto..." class="w-full bg-bg rounded-xl px-6 py-4 text-gray-300 shadow-neu-in focus:outline-none focus:ring-1 focus:ring-accent/50 transition-all placeholder-gray-600 resize-none"></textarea>
                </div>
                <button type="submit" class="w-full py-4 rounded-xl bg-bg text-accent font-bold shadow-neu-out hover:text-white hover:shadow-neu-out-sm active:shadow-neu-in active:scale-[0.99] transition-all duration-200 flex items-center justify-center gap-2">
                    <i class="ph ph-paper-plane-right text-xl"></i>
                    TRANSMITIR MENSAJE
                </button>
            </form>
        </div>
    </section>

<?php
// 3. Incluimos el cierre del documento
include 'footer.php';
?>
<?php
// system_content.php - OFFICIAL LOOK V3 (ULTRA CLEAN & MASSIVE)
?>
<div id="game-features" class="min-h-screen bg-white text-[#0d1e30] pt-40 pb-40 relative">
    <!-- Close Button (X) -->
    <a href="index.php" class="fixed top-24 right-12 z-[99] opacity-30 hover:opacity-100 transition-opacity">
        <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="0.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
        </svg>
    </a>

    <!-- Container Utama - Lebar Penuh & Responsif -->
    <div class="w-full px-10 md:px-24 flex flex-col lg:flex-row gap-20 lg:gap-32">

        <!-- Sidebar Navigation (TANPA TAG <NAV> BIAR GAK KENA STYLE GLOBAL) -->
        <aside class="lg:w-64 flex-shrink-0">
            <div class="sticky top-48">
                <div class="sidebar-wrapper flex flex-col gap-12 bg-transparent">
                    <button onclick="switchTab('graphics')"
                        class="feature-nav-btn active group text-left block w-full bg-transparent border-none p-0"
                        data-tab="graphics">
                        <span
                            class="text-[14px] font-black tracking-[0.4em] uppercase opacity-30 group-[.active]:opacity-100 group-[.active]:text-[#0d1e30] transition-all">Graphics</span>
                        <div class="h-1 w-0 group-[.active]:w-10 bg-[#00A3FF] mt-3 transition-all duration-500"></div>
                    </button>
                    <button onclick="switchTab('system')"
                        class="feature-nav-btn group text-left block w-full bg-transparent border-none p-0"
                        data-tab="system">
                        <span
                            class="text-[14px] font-black tracking-[0.4em] uppercase opacity-30 group-[.active]:opacity-100 transition-all">System</span>
                        <div class="h-1 w-0 group-[.active]:w-10 bg-[#00A3FF] mt-3 transition-all duration-500"></div>
                    </button>
                    <button onclick="switchTab('story')"
                        class="feature-nav-btn group text-left block w-full bg-transparent border-none p-0"
                        data-tab="story">
                        <span
                            class="text-[14px] font-black tracking-[0.4em] uppercase opacity-30 group-[.active]:opacity-100 transition-all">Story</span>
                        <div class="h-1 w-0 group-[.active]:w-10 bg-[#00A3FF] mt-3 transition-all duration-500"></div>
                    </button>
                    <button onclick="switchTab('animation')"
                        class="feature-nav-btn group text-left block w-full bg-transparent border-none p-0"
                        data-tab="animation">
                        <span
                            class="text-[14px] font-black tracking-[0.4em] uppercase opacity-30 group-[.active]:opacity-100 transition-all">Animation</span>
                        <div class="h-1 w-0 group-[.active]:w-10 bg-[#00A3FF] mt-3 transition-all duration-500"></div>
                    </button>
                </div>
            </div>
        </aside>

        <!-- Content Area Area Utama (JAUH LEBIH BESAR) -->
        <main class="flex-grow">

            <!-- Graphics Section -->
            <div id="tab-graphics" class="feature-tab-content active w-full">
                <div class="flex flex-col xl:flex-row items-center xl:items-start gap-16 xl:gap-24 mb-24">
                    <div class="w-full xl:w-[50%]">
                        <div class="text-[12px] font-black tracking-[0.6em] uppercase opacity-40 mb-5">Feature #1</div>
                        <h2 class="text-8xl md:text-[140px] xl:text-[160px] font-serif tracking-tighter leading-none"
                            style="font-family: 'Playfair Display', serif; color: #0d1e30;">Graphics</h2>
                    </div>
                    <!-- Garis Vertikal Official -->
                    <div class="hidden xl:block w-[1px] h-48 bg-gray-200 relative">
                        <div class="absolute top-0 left-0 w-full h-1/2 bg-[#00A3FF]"></div>
                    </div>
                    <div class="w-full xl:w-[45%] pt-10">
                        <p class="text-xl md:text-2xl text-[#5a6a7b] leading-[1.8] font-normal"
                            style="font-family: 'Outfit', sans-serif;">
                            4k • 60fps on modern consoles. 2D character illustrations, 3D models, backgrounds, and UI
                            have all been redone with stunning visuals.
                        </p>
                    </div>
                </div>
                <!-- Gambar Skala Besar -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <img src="assets/images/game_feature/Graphic1.jpeg" class="w-full h-auto shadow-2xl" alt="G1">
                    <img src="assets/images/game_feature/Graphic2.jpeg" class="w-full h-auto shadow-2xl" alt="G2">
                </div>
            </div>

            <!-- Tab Content: System -->
            <div id="tab-system" class="feature-tab-content hidden w-full">
                <div class="flex flex-col xl:flex-row items-center xl:items-start gap-16 xl:gap-24 mb-24">
                    <div class="w-full xl:w-[50%]">
                        <div class="text-[12px] font-black tracking-[0.6em] uppercase opacity-40 mb-5">Feature #2</div>
                        <h2 class="text-8xl md:text-[140px] xl:text-[160px] font-serif tracking-tighter leading-none"
                            style="font-family: 'Playfair Display', serif; color: #0d1e30;">System</h2>
                    </div>
                    <div class="hidden xl:block w-[1px] h-48 bg-gray-200 relative">
                        <div class="absolute top-0 left-0 w-full h-1/2 bg-[#00A3FF]"></div>
                    </div>
                    <div class="w-full xl:w-[45%] pt-10">
                        <p class="text-xl md:text-2xl text-[#5a6a7b] leading-[1.8] font-normal"
                            style="font-family: 'Outfit', sans-serif;">
                            Mechanics and user interfaces have been brushed up along with fine tuning of the game to
                            improve the player experience.
                        </p>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <img src="assets/images/game_feature/System1.jpeg" class="w-full h-auto shadow-2xl" alt="S1">
                    <img src="assets/images/game_feature/System2.png" class="w-full h-auto shadow-2xl" alt="S2">
                </div>
            </div>

            <!-- Tab Content: Story -->
            <div id="tab-story" class="feature-tab-content hidden w-full">
                <div class="flex flex-col xl:flex-row items-center xl:items-start gap-16 xl:gap-24 mb-24">
                    <div class="w-full xl:w-[50%]">
                        <div class="text-[12px] font-black tracking-[0.6em] uppercase opacity-40 mb-5">Feature #3</div>
                        <h2 class="text-8xl md:text-[140px] xl:text-[160px] font-serif tracking-tighter leading-none"
                            style="font-family: 'Playfair Display', serif; color: #0d1e30;">Story</h2>
                    </div>
                    <div class="hidden xl:block w-[1px] h-48 bg-gray-200 relative">
                        <div class="absolute top-0 left-0 w-full h-1/2 bg-[#00A3FF]"></div>
                    </div>
                    <div class="w-full xl:w-[45%] pt-10">
                        <p class="text-xl md:text-2xl text-[#5a6a7b] leading-[1.8] font-normal"
                            style="font-family: 'Outfit', sans-serif;">
                            New event scenes with characters. More battle dialogue and voiced lines. Experience deep
                            connections and emotional moments.
                        </p>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <img src="assets/images/game_feature/Story1.jpeg" class="w-full h-auto shadow-2xl" alt="St1">
                    <img src="assets/images/game_feature/Story2.jpeg" class="w-full h-auto shadow-2xl" alt="St2">
                </div>
            </div>

            <!-- Tab Content: Animation -->
            <div id="tab-animation" class="feature-tab-content hidden w-full">
                <div class="flex flex-col xl:flex-row items-center xl:items-start gap-16 xl:gap-24 mb-24">
                    <div class="w-full xl:w-[50%]">
                        <div class="text-[12px] font-black tracking-[0.6em] uppercase opacity-40 mb-5">Feature #4</div>
                        <h2 class="text-8xl md:text-[140px] xl:text-[160px] font-serif tracking-tighter leading-none"
                            style="font-family: 'Playfair Display', serif; color: #0d1e30;">Animation</h2>
                    </div>
                    <div class="hidden xl:block w-[1px] h-48 bg-gray-200 relative">
                        <div class="absolute top-0 left-0 w-full h-1/2 bg-[#00A3FF]"></div>
                    </div>
                    <div class="w-full xl:w-[45%] pt-10">
                        <p class="text-xl md:text-2xl text-[#5a6a7b] leading-[1.8] font-normal"
                            style="font-family: 'Outfit', sans-serif;">
                            Redone cutscenes in both hand-drawn 2D and in-engine 3D. See your favorite moments
                            beautifully remade from scratch.
                        </p>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <img src="assets/images/game_feature/Animation1.png" class="w-full h-auto shadow-2xl" alt="A1">
                    <img src="assets/images/game_feature/Animation2.png" class="w-full h-auto shadow-2xl" alt="A2">
                </div>
            </div>

        </main>
    </div>
</div>

<!-- STYLE KHUSUS (PAKAI ID BIAR GAK KEBENTROK) -->
<style>
    /* RESET TOTAL */
    #game-features {
        background: white !important;
    }

    /*Sidebar reset - Hapus SEMUA background yang mungkin nempel */
    .sidebar-wrapper,
    .sidebar-wrapper *,
    .feature-nav-btn {
        background: transparent !important;
        background-image: none !important;
        box-shadow: none !important;
        border: none !important;
    }

    .feature-tab-content {
        display: none !important;
    }

    .feature-tab-content.active {
        display: block !important;
        animation: contentShow 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    @keyframes contentShow {
        from {
            opacity: 0;
            transform: translateY(40px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
<section id="map" class="py-20 bg-zinc-900 relative overflow-hidden">
    <!-- Background Decor -->
    <div class="absolute top-0 right-0 w-64 h-64 bg-p3-blue/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2">
    </div>

    <div class="container mx-auto px-8 relative z-10">
        <div class="flex flex-col items-center mb-12 reveal">
            <span class="text-p3-blue font-black tracking-widest italic">NAVIGATION</span>
            <h2 class="text-5xl font-black italic tracking-tighter text-white">TATSUMI PORT ISLAND</h2>
        </div>

        <div id="map-inner-container"
            class="relative w-full max-w-5xl mx-auto aspect-video bg-black/50 border-2 border-p3-blue/30 rounded-lg overflow-hidden shadow-2xl group reveal">
            <!-- Map Image Placeholder -->
            <img src="assets/images/map.png" alt="Tatsumi Port Island Map"
                class="w-full h-full object-cover opacity-90 group-hover:opacity-100 transition-opacity duration-500">

            <!-- Map Pins -->
            <!-- Gekkoukan High -->
            <div class="map-pin absolute top-[30%] left-[45%] group/pin" data-location="gekkoukan">
                <div
                    class="w-6 h-6 bg-p3-blue rounded-full border-2 border-white animate-pulse shadow-[0_0_15px_rgba(0,195,255,0.8)] cursor-pointer hover:scale-125 transition-transform">
                </div>
                <!-- Location Label -->
                <div
                    class="absolute top-8 left-1/2 -translate-x-1/2 whitespace-nowrap opacity-0 group-hover/pin:opacity-100 transition-opacity duration-300 pointer-events-none z-20">
                    <span
                        class="bg-black/80 text-white text-xs font-bold px-2 py-1 rounded border border-p3-blue">Gekkoukan
                        High</span>
                </div>
            </div>

            <!-- Paulownia Mall -->
            <div class="map-pin absolute top-[50%] right-[30%] group/pin" data-location="paulownia">
                <div
                    class="w-6 h-6 bg-p3-blue rounded-full border-2 border-white animate-pulse shadow-[0_0_15px_rgba(0,195,255,0.8)] cursor-pointer hover:scale-125 transition-transform">
                </div>
                <!-- Location Label -->
                <div
                    class="absolute top-8 left-1/2 -translate-x-1/2 whitespace-nowrap opacity-0 group-hover/pin:opacity-100 transition-opacity duration-300 pointer-events-none z-20">
                    <span
                        class="bg-black/80 text-white text-xs font-bold px-2 py-1 rounded border border-p3-blue">Paulownia
                        Mall</span>
                </div>
            </div>

            <!-- Iwatodai Station -->
            <div class="map-pin absolute bottom-[30%] left-[30%] group/pin" data-location="station">
                <div
                    class="w-6 h-6 bg-p3-blue rounded-full border-2 border-white animate-pulse shadow-[0_0_15px_rgba(0,195,255,0.8)] cursor-pointer hover:scale-125 transition-transform">
                </div>
                <!-- Location Label -->
                <div
                    class="absolute top-8 left-1/2 -translate-x-1/2 whitespace-nowrap opacity-0 group-hover/pin:opacity-100 transition-opacity duration-300 pointer-events-none z-20">
                    <span
                        class="bg-black/80 text-white text-xs font-bold px-2 py-1 rounded border border-p3-blue">Iwatodai
                        Station</span>
                </div>
            </div>

            <!-- Iwatodai Dorm -->
            <div class="map-pin absolute bottom-[40%] right-[40%] group/pin" data-location="dorm">
                <div
                    class="w-6 h-6 bg-p3-blue rounded-full border-2 border-white animate-pulse shadow-[0_0_15px_rgba(0,195,255,0.8)] cursor-pointer hover:scale-125 transition-transform">
                </div>
                <!-- Location Label -->
                <div
                    class="absolute top-8 left-1/2 -translate-x-1/2 whitespace-nowrap opacity-0 group-hover/pin:opacity-100 transition-opacity duration-300 pointer-events-none z-20">
                    <span
                        class="bg-black/80 text-white text-xs font-bold px-2 py-1 rounded border border-p3-blue">Iwatodai
                        Dorm</span>
                </div>
            </div>

            <!-- Naganaki Shrine -->
            <div class="map-pin absolute top-[20%] left-[20%] group/pin" data-location="shrine">
                <div
                    class="w-6 h-6 bg-p3-blue rounded-full border-2 border-white animate-pulse shadow-[0_0_15px_rgba(0,195,255,0.8)] cursor-pointer hover:scale-125 transition-transform">
                </div>
                <!-- Location Label -->
                <div
                    class="absolute top-8 left-1/2 -translate-x-1/2 whitespace-nowrap opacity-0 group-hover/pin:opacity-100 transition-opacity duration-300 pointer-events-none z-20">
                    <span
                        class="bg-black/80 text-white text-xs font-bold px-2 py-1 rounded border border-p3-blue">Naganaki
                        Shrine</span>
                </div>
            </div>

            <!-- Port Island Station -->
            <div class="map-pin absolute bottom-[15%] right-[20%] group/pin" data-location="port_station">
                <div
                    class="w-6 h-6 bg-p3-blue rounded-full border-2 border-white animate-pulse shadow-[0_0_15px_rgba(0,195,255,0.8)] cursor-pointer hover:scale-125 transition-transform">
                </div>
                <!-- Location Label -->
                <div
                    class="absolute top-8 left-1/2 -translate-x-1/2 whitespace-nowrap opacity-0 group-hover/pin:opacity-100 transition-opacity duration-300 pointer-events-none z-20">
                    <span class="bg-black/80 text-white text-xs font-bold px-2 py-1 rounded border border-p3-blue">Port
                        Island Station</span>
                </div>
            </div>

            <!-- Context Popup (Hidden by default, shown on hover via JS) -->
            <div id="map-popup"
                class="absolute pointer-events-none opacity-0 transition-opacity duration-300 z-50 w-64 bg-black/90 border-2 border-p3-blue transform -translate-y-full -translate-x-1/2 top-0 left-0">
                <div class="relative w-full h-32 overflow-hidden border-b border-p3-blue/50">
                    <img id="map-popup-img" src="" alt="Location" class="w-full h-full object-cover">
                </div>
                <div class="p-3">
                    <h4 id="map-popup-title" class="text-p3-blue font-black italic text-lg leading-none mb-1">LOCATION
                        NAME</h4>
                    <p id="map-popup-desc" class="text-gray-300 text-xs leading-tight">Description of the location goes
                        here.</p>
                </div>
            </div>

        </div>
    </div>
</section>
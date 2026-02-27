<?php
// Fetch all characters
$stmt = $pdo->prepare("SELECT * FROM characters ORDER BY is_sees DESC, id ASC");
$stmt->execute();
$allChars = $stmt->fetchAll();

// Character Color Mapping (P3R Official Themes)
$charColors = [
    'Makoto Yuki' => '#00A3FF',    // Blue
    'Yukari Takeba' => '#FF85D0',  // Pink
    'Junpei Iori' => '#4CAF50',    // Green
    'Akihiko Sanada' => '#FF0000', // Red
    'Mitsuru Kirijo' => '#800000', // Maroon
    'Fuuka Yamagishi' => '#01E3C8', // Cyan/Mint
    'Aigis' => '#FFD54F',          // Gold
    'Ken Amada' => '#3F51B5',      // Indigo
    'Koromaru' => '#EEEEEE',       // White
    'Shinjiro Aragaki' => '#212121', // Dark Gray
    'Takaya Sakaki' => '#88C193',  // Strega Green
    'Jin Shirato' => '#88C193',    // Strega Green
    'Chidori Yoshino' => '#88C193' // Strega Green
];
?>

<link rel="stylesheet" href="css/characters.css">

<section id="characters" class="relative overflow-hidden transition-colors duration-1000 bg-p3-blue"
    style="background-color: #00A3FF;">
    <!-- Background Gradient -->
    <div class="absolute inset-0 bg-gradient-to-br from-black/20 to-transparent pointer-events-none z-0"></div>

    <div class="container mx-auto px-8 relative z-10 py-20 min-h-screen flex flex-col justify-center">
        <!-- Main Group Title (Floating in Background) -->
        <div class="absolute inset-0 flex items-center justify-center pointer-events-none z-0 overflow-hidden">
            <h2 id="group-title" class="sees-title text-center opacity-10">S.E.E.S.</h2>
        </div>

        <div class="char-slider-viewport overflow-hidden relative z-10">
            <div id="char-slider-track" class="flex transition-transform duration-700 ease-out">
                <?php foreach ($allChars as $index => $char):
                    $bgColor = $charColors[$char['name']] ?? '#00A3FF';
                    ?>
                    <div class="char-slide flex-shrink-0 w-full grid grid-cols-1 lg:grid-cols-12 gap-12 items-center relative"
                        data-color="<?php echo $bgColor; ?>"
                        data-theme="<?php echo $char['is_sees'] ? 'sees' : 'strega'; ?>">

                        <!-- Click to Explore Overlay (Only on First Character) -->
                        <?php if ($index === 0): ?>
                            <div id="char-unlock-overlay"
                                class="absolute inset-0 z-50 flex items-center justify-center cursor-pointer group">
                                <div class="absolute inset-0 bg-black/20 group-hover:bg-black/10 transition-colors"></div>
                                <div class="relative z-10 flex flex-col items-center animate-pulse">
                                    <div
                                        class="w-24 h-24 border-2 border-white rounded-full flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122" />
                                        </svg>
                                    </div>
                                    <span class="text-xs uppercase tracking-[0.5em] font-black">Click to Explore Roster</span>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Left Side: Character Info -->
                        <div class="lg:col-span-7">
                            <div class="char-info-box">
                                <p class="text-xl lg:text-2xl mb-8 font-light leading-relaxed max-w-lg opacity-80 italic">
                                    "<?php echo htmlspecialchars($char['description']); ?>"
                                </p>
                                <div
                                    class="character-name-display text-6xl lg:text-8xl font-black italic tracking-tighter uppercase mb-6 leading-none">
                                    <?php echo htmlspecialchars($char['name']); ?>
                                </div>
                                <div
                                    class="text-white/50 text-xl font-bold tracking-[0.2em] italic flex items-center gap-4">
                                    <span class="border-l-4 border-white pl-4">PERSONA:
                                        <?php echo htmlspecialchars($char['persona']); ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- Right Side: Big Portrait -->
                        <div class="lg:col-span-5 relative h-[500px] lg:h-[700px]">
                            <img src="<?php echo htmlspecialchars($char['image_url']); ?>"
                                alt="<?php echo htmlspecialchars($char['name']); ?>"
                                class="w-full h-full object-contain object-right-bottom drop-shadow-[-30px_0_50px_rgba(0,0,0,0.3)] char-image-clickable"
                                onclick="openCharModal(<?php echo htmlspecialchars(json_encode($char)); ?>)"
                                data-char-id="<?php echo $char['id']; ?>">
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Navigation Footer -->
        <div id="char-nav-container"
            class="mt-12 relative z-20 flex flex-wrap gap-x-6 gap-y-4 items-center justify-center lg:justify-start">
            <div
                class="text-[10px] font-bold tracking-[0.4em] opacity-40 uppercase italic w-full text-center lg:text-left mb-2">
                Active Roster</div>
            <?php foreach ($allChars as $index => $char): ?>
                <button onclick="switchCharacter(<?php echo $index; ?>)"
                    class="char-nav-btn text-xs uppercase tracking-widest <?php echo $index === 0 ? 'active' : ''; ?>"
                    data-index="<?php echo $index; ?>">
                    <?php echo htmlspecialchars($char['name']); ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex flex-col items-center opacity-30">
        <span class="text-[8px] uppercase tracking-[0.5em] font-bold mb-2">Scroll to Slide</span>
        <div class="w-px h-8 bg-white/50"></div>
    </div>

    <!-- Character Modal -->
    <div id="charModal" class="char-modal">
        <div class="char-modal-content">
            <span class="char-modal-close" onclick="closeCharModal()">&times;</span>
            <img id="modalCharImage" src="" alt="Character" class="char-modal-image">
            <h2 id="modalCharName" class="char-modal-name"></h2>
            <p id="modalCharRole" class="char-modal-role"></p>
            <div class="char-modal-persona">
                <div class="char-modal-persona-label">Persona</div>
                <div id="modalCharPersona" class="char-modal-persona-name"></div>
            </div>
            <p id="modalCharDesc" class="char-modal-description"></p>
        </div>
    </div>
</section>
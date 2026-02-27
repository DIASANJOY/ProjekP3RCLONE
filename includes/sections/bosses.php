<?php
// Fetch Strega members from database
$stmt = $pdo->prepare("SELECT * FROM characters WHERE is_sees = FALSE");
$stmt->execute();
$strega = $stmt->fetchAll();

// Fetch Arcana Bosses from database
$stmt = $pdo->query("SELECT * FROM bosses");
$bosses = $stmt->fetchAll();
?>

<section id="bosses" class="py-32 bg-p3-dark text-white overflow-hidden relative">
    <div class="absolute top-0 right-0 w-1/3 h-full bg-red-600/5 -skew-x-12 transform translate-x-20"></div>

    <div class="container mx-auto px-8 relative z-10">
        <!-- Strega Trio Section -->
        <div class="flex flex-col mb-16 items-end reveal">
            <span class="text-red-500 font-black tracking-widest italic">THE ENEMY: STREGA</span>
            <h2 class="text-7xl font-black italic tracking-tighter underline decoration-red-600">STREGA</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-32">
            <?php foreach ($strega as $member): ?>
                <div
                    class="strega-card group relative bg-zinc-900 border-b-2 border-red-600/30 p-8 pt-16 overflow-hidden slanted-right hover:border-red-600 transition-all">
                    <img src="<?php echo htmlspecialchars($member['image_url']); ?>"
                        class="w-full h-64 object-contain filter grayscale group-hover:grayscale-0 transition-all mb-4"
                        alt="<?php echo htmlspecialchars($member['name']); ?>">
                    <div class="relative z-10">
                        <span
                            class="text-red-500 font-bold italic text-xs uppercase"><?php echo htmlspecialchars($member['persona']); ?></span>
                        <h3 class="text-3xl font-black italic mb-4"><?php echo htmlspecialchars($member['name']); ?></h3>
                        <p class="text-xs text-gray-400"><?php echo htmlspecialchars($member['description']); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Arcana Bosses Section -->
        <div class="flex flex-col mb-16 reveal">
            <span class="text-gray-500 font-black tracking-widest italic">SHADOWS OF THE ARCANA</span>
            <h2 class="text-6xl font-black italic tracking-tighter">BOSSES</h2>
        </div>

        <div class="space-y-6 reveal">
            <?php foreach ($bosses as $boss): ?>
                <div
                    class="boss-item bg-zinc-900 border-r-8 border-transparent hover:border-red-600 p-8 transition-all hover:translate-x-4 group relative overflow-hidden slanted-left">
                    <div class="flex flex-col md:flex-row gap-12 items-center relative z-10">
                        <!-- Boss Image Thumbnail -->
                        <div
                            class="w-48 h-48 flex-shrink-0 bg-black/50 p-4 border border-zinc-800 rotate-3 group-hover:rotate-0 transition-transform">
                            <img src="<?php echo htmlspecialchars($boss['image_url']); ?>"
                                class="w-full h-full object-contain filter grayscale group-hover:grayscale-0 transition-all duration-500"
                                alt="<?php echo htmlspecialchars($boss['name']); ?>">
                        </div>

                        <!-- Boss Info -->
                        <div class="flex-grow">
                            <div class="flex items-center gap-4 mb-2">
                                <span
                                    class="px-3 py-1 bg-red-600/20 text-red-500 font-bold italic text-xs border border-red-600/50">
                                    <?php echo htmlspecialchars($boss['arcana']); ?>
                                </span>
                                <h3 class="text-3xl font-black italic group-hover:text-red-500 transition-colors">
                                    <?php echo htmlspecialchars($boss['name']); ?>
                                </h3>
                            </div>
                            <p class="text-gray-400 max-w-2xl leading-relaxed">
                                <?php echo htmlspecialchars($boss['description']); ?>
                            </p>
                        </div>

                        <!-- Accent -->
                        <div
                            class="absolute -right-10 top-1/2 -translate-y-1/2 text-[8rem] font-black italic text-white/5 pointer-events-none group-hover:text-red-600/10 transition-colors">
                            <?php echo substr($boss['arcana'], 0, 2); ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
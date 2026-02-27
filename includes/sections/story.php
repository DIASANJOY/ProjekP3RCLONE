<?php
// Fetch story from database
$stmt = $pdo->query("SELECT * FROM story");
$stories = $stmt->fetchAll();
?>

<!-- Introduction Section (Official Look) -->
<section id="introduction" class="py-32 bg-[#cedbe6] text-[#0d1e30] overflow-hidden">
    <div class="container mx-auto px-12 max-w-[1400px]">
        <div class="flex flex-col lg:flex-row items-center gap-20">
            <div class="lg:w-1/2 reveal">
                <h2 class="text-7xl md:text-[120px] font-serif tracking-tighter leading-none mb-12"
                    style="font-family: 'Playfair Display', serif; color: #0d1e30;">Introduction</h2>
                <div class="space-y-8 text-[16px] md:text-[18px] leading-[1.8] text-[#3a4a5b] font-normal max-w-xl"
                    style="font-family: 'Outfit', sans-serif;">
                    <p>
                        Life doesn't always go as planned, and you—as the protagonist—transfer into Gekkoukan High
                        School, located at the center of the man-made Tatsumi Port Island only for a terrifying creature
                        to attack your dorm.
                    </p>
                    <p>
                        In the midst of chaos, you awaken to your Persona—a powerful force that can be used to fight
                        back.
                    </p>
                    <p>
                        A group of others who share this power recruit you into their Specialized Extracurricular
                        Execution Squad (S.E.E.S.), and so begins your journey to uncover the mysteries behind these
                        incidents...
                    </p>
                </div>
            </div>
            <div class="lg:w-1/2 reveal">
                <div class="relative">
                    <img src="assets/images/intro.png" class="w-full h-auto shadow-2xl"
                        alt="Persona 3 Reload Introduction"
                        onerror="this.src='https://placehold.co/800x450/001a33/00A3FF?text=P3RE+Introduction'">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- The Dark Hour Section -->
<section id="story" class="py-32 relative bg-[#090a0c] overflow-hidden">
    <!-- Slanted Divider -->
    <div class="absolute top-0 left-0 w-full h-32 bg-[#cedbe6] -skew-y-3 transform -translate-y-16"></div>

    <div class="container mx-auto px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
            <div class="reveal">
                <span class="text-p3-blue font-black tracking-widest italic block mb-4 uppercase">The Dark Hour</span>
                <h2 class="text-6xl font-black italic tracking-tighter text-white mb-8 uppercase">Story</h2>

                <?php foreach ($stories as $story): ?>
                    <h3 class="text-2xl font-bold italic text-p3-blue mb-4 uppercase">
                        <?php echo htmlspecialchars($story['title']); ?>
                    </h3>
                    <p class="text-gray-400 leading-loose text-lg mb-8">
                        <?php echo nl2br(htmlspecialchars($story['content'])); ?>
                    </p>
                <?php endforeach; ?>
            </div>

            <div class="relative reveal">
                <div class="absolute inset-0 border-4 border-p3-blue -m-4 -skew-x-6"></div>
                <img src="assets/images/screenshots/3.jpeg" class="w-full h-full object-cover relative z-10 shadow-2xl"
                    onerror="this.src='https://placehold.co/1280x720/001a33/00A3FF?text=Tartarus+Tower'"
                    alt="P3RE Story Visual">
            </div>
        </div>
    </div>
</section>
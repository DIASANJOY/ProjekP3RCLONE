<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Persona 3 Reload | Official Clone</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;900&family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,900&display=swap"
        rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    <!-- GSAP -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>

    <!-- Google Translate Base (Hidden) -->
    <div id="google_translate_element" style="display:none"></div>
    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'en',
                autoDisplay: false
            }, 'google_translate_element');
        }

        function changeLanguage(langCode) {
            const select = document.querySelector('.goog-te-combo');
            if (select) {
                select.value = langCode;
                select.dispatchEvent(new Event('change'));
            }
        }
    </script>
    <script type="text/javascript"
        src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

    <style>
        /* Hide Google Branding */
        .goog-te-banner-frame.skiptranslate,
        .goog-te-gadget-icon,
        iframe.goog-te-banner-frame {
            display: none !important;
        }

        body {
            top: 0 !important;
            font-family: 'Outfit', sans-serif;
        }

        /* Language Top Bar - Slim & Non-Fullscreen */
        #lang-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: auto;
            background: white;
            z-index: 99999;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            border-bottom: 3px solid #00A3FF;
            padding: 15px 40px;
            transform: translateY(-110%);
            transition: transform 0.6s cubic-bezier(0.16, 1, 0.2, 1);
            display: block !important;
            pointer-events: none;
        }

        #lang-overlay.active {
            transform: translateY(0);
            pointer-events: auto;
        }

        .lang-inner {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            gap: 40px;
        }

        .lang-grid {
            flex-grow: 1;
            display: grid;
            grid-template-columns: repeat(10, 1fr);
            gap: 15px;
        }

        .lang-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px;
            color: #0d1e30;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            cursor: pointer;
            transition: all 0.2s;
            border: 1px solid transparent;
            opacity: 0;
            transform: translateY(-20px);
        }

        #lang-overlay.active .lang-item {
            animation: itemDrop 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        /* Staggered Drop Animation */
        #lang-overlay.active .lang-item:nth-child(n) { animation-delay: calc(var(--i) * 0.02s); }

        @keyframes itemDrop {
            to { opacity: 1; transform: translateY(0); }
        }

        nav {
            transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1) !important;
        }

        nav.lang-open {
            transform: translateY(110px);
        }

        .lang-box {
            width: 8px;
            height: 8px;
            background: #00A3FF;
            flex-shrink: 0;
        }

        .lang-item:hover .lang-box {
            transform: scale(1.3) rotate(45deg);
        }

        .close-lang {
            cursor: pointer;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ccc;
            border: 1px solid #efefef;
            transition: all 0.3s;
        }

        .close-lang:hover {
            background: #ff0055;
            color: white;
            border-color: #ff0055;
            transform: rotate(90deg);
        }

        @media (max-width: 1200px) {
            .lang-grid { grid-template-columns: repeat(5, 1fr); }
            nav.lang-open { transform: translateY(180px); }
        }
        @media (max-width: 768px) {
            .lang-grid { grid-template-columns: repeat(2, 1fr); }
            nav.lang-open { transform: translateY(350px); }
        }
    </style>
</head>

<body>
    <!-- Language Selection Bar -->
    <div id="lang-overlay" class="notranslate">
        <div class="lang-inner">
            <div class="flex-shrink-0">
                <div class="text-[9px] font-black tracking-[0.3em] uppercase opacity-40 mb-1">Region</div>
                <div class="text-xs font-serif italic text-p3-blue">Language</div>
            </div>

            <div class="lang-grid">
                <div onclick="selectLang('en')" class="lang-item" style="--i:1"><span class="lang-box"></span>English</div>
                <div onclick="selectLang('ja')" class="lang-item" style="--i:2"><span class="lang-box"></span>Japanese</div>
                <div onclick="selectLang('id')" class="lang-item" style="--i:3"><span class="lang-box"></span>Indonesian</div>
                <div onclick="selectLang('ko')" class="lang-item" style="--i:4"><span class="lang-box"></span>Korean</div>
                <div onclick="selectLang('zh-CN')" class="lang-item" style="--i:5"><span class="lang-box"></span>Chinese</div>
                <div onclick="selectLang('fr')" class="lang-item" style="--i:6"><span class="lang-box"></span>French</div>
                <div onclick="selectLang('de')" class="lang-item" style="--i:7"><span class="lang-box"></span>German</div>
                <div onclick="selectLang('it')" class="lang-item" style="--i:8"><span class="lang-box"></span>Italian</div>
                <div onclick="selectLang('es')" class="lang-item" style="--i:9"><span class="lang-box"></span>Spanish</div>
                <div onclick="selectLang('pt')" class="lang-item" style="--i:10"><span class="lang-box"></span>Portuguese</div>

                <div onclick="selectLang('ru')" class="lang-item" style="--i:11"><span class="lang-box"></span>Russian</div>
                <div onclick="selectLang('th')" class="lang-item" style="--i:12"><span class="lang-box"></span>Thai</div>
                <div onclick="selectLang('vi')" class="lang-item" style="--i:13"><span class="lang-box"></span>Vietnamese</div>
                <div onclick="selectLang('tl')" class="lang-item" style="--i:14"><span class="lang-box"></span>Filipino</div>
                <div onclick="selectLang('ar')" class="lang-item" style="--i:15"><span class="lang-box"></span>Arabic</div>
                <div onclick="selectLang('tr')" class="lang-item" style="--i:16"><span class="lang-box"></span>Turkish</div>
                <div onclick="selectLang('pl')" class="lang-item" style="--i:17"><span class="lang-box"></span>Polish</div>
                <div onclick="selectLang('nl')" class="lang-item" style="--i:18"><span class="lang-box"></span>Dutch</div>
                <div onclick="selectLang('sv')" class="lang-item" style="--i:19"><span class="lang-box"></span>Swedish</div>
                <div onclick="selectLang('hi')" class="lang-item" style="--i:20"><span class="lang-box"></span>Hindi</div>
            </div>

            <div class="close-lang" onclick="toggleLang()">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </div>
        </div>
    </div>

    <!-- Memento Mori Intro Animation -->
    <div id="p3r-preloader"
        class="fixed inset-0 z-[9999] flex items-center justify-center bg-white overflow-hidden transition-opacity duration-1000"
        style="background-color: white;">
        <div class="blue-wave absolute top-[-200%] left-0 w-full h-[150%] bg-[#00A3FF] z-10"
            style="background-color: #00A3FF;"></div>
        <div
            class="memento-text-container relative z-20 text-center flex flex-col items-center justify-center opacity-0">
            <h1 class="font-serif text-5xl md:text-6xl mb-6 tracking-tight"
                style="font-family: 'Playfair Display', serif; color: #0d1e30;">Memento Mori</h1>
            <div class="text-[10px] md:text-xs font-sans uppercase tracking-[0.2em] leading-[2]"
                style="color: #1f2937;">
                <p>Remember: You Will Die.</p>
                <p>Time never waits.</p>
                <p>It delivers all equally to the same end.</p>
            </div>
        </div>
    </div>

    <!-- Script to instantly hide preloader if already played in this session -->
    <script>
        if (sessionStorage.getItem('p3r_intro_played') === 'true') {
            document.getElementById('p3r-preloader').style.display = 'none';
        }

        function toggleLang() {
            document.getElementById('lang-overlay').classList.toggle('active');
            document.querySelector('nav').classList.toggle('lang-open');
        }

        function selectLang(code) {
            changeLanguage(code);
            toggleLang();
        }
    </script>

    <nav class="fixed w-full z-50 flex justify-between items-center px-8 py-6 transition-all duration-500">
        <div class="p3-logo text-xl font-black italic tracking-tighter">
            <a href="index.php"><span class="text-white">PERSONA</span><span class="text-p3-blue">3</span> <span
                    class="text-white">RELOAD</span></a>
        </div>

        <div class="links hidden md:flex space-x-12">
            <a href="index.php" class="nav-link text-white hover:text-p3-blue transition-colors uppercase">Top</a>
            <a href="index.php#story"
                class="nav-link text-white hover:text-p3-blue transition-colors uppercase">Story</a>
            <a href="index.php#characters"
                class="nav-link text-white hover:text-p3-blue transition-colors uppercase">Character</a>
            <a href="system.php" class="nav-link text-white hover:text-p3-blue transition-colors uppercase">Game
                Feature</a>
            <a href="media.php" class="nav-link text-white hover:text-p3-blue transition-colors uppercase">Media</a>
        </div>

        <button onclick="toggleLang()"
            class="btn-buy px-8 py-2 text-black font-bold uppercase tracking-wider">Lang</button>
    </nav>
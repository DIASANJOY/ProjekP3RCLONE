/* P3RE Animations */
document.addEventListener('DOMContentLoaded', () => {
    // Register GSAP plugins
    gsap.registerPlugin(ScrollTrigger);

    // Memento Mori Preloader Logic
    const preloader = document.getElementById('p3r-preloader');
    let introDelay = 0; // Default: no delay

    // Check if intro has already been played in this session
    const isIntroPlayed = sessionStorage.getItem('p3r_intro_played') === 'true';

    const removePreloader = () => {
        if (!preloader) return;
        // Wait 4 seconds for the blue wave and text animation to finish
        setTimeout(() => {
            preloader.classList.add('opacity-0', 'pointer-events-none');

            setTimeout(() => {
                preloader.remove();
                document.body.style.overflow = '';
                window.scrollTo(0, 0);
            }, 1000);
        }, 4000);
    };

    if (preloader && !isIntroPlayed && preloader.style.display !== 'none') {
        introDelay = 4; // Add 4 seconds delay to hero animations
        document.body.style.overflow = 'hidden';
        removePreloader();

        // Mark intro as played so it doesn't run again on page refresh/navigate
        sessionStorage.setItem('p3r_intro_played', 'true');

        // Safety fallback: Force remove after 7 seconds if still present
        setTimeout(() => {
            if (document.getElementById('p3r-preloader')) {
                preloader.remove();
                document.body.style.overflow = '';
            }
        }, 7000);
    } else if (preloader) {
        // If already played, instantly remove from DOM to keep things clean
        preloader.remove();
    }

    // Hero entrance animations (Delayed to wait for Intro ONLY if it plays)
    gsap.from('.hero-character-render', {
        x: -200,
        opacity: 0,
        duration: 2,
        ease: "expo.out",
        delay: introDelay + 0.2
    });

    gsap.from('.hero-title-container', {
        y: 100,
        opacity: 0,
        duration: 1.5,
        ease: "power4.out",
        delay: introDelay + 0.5
    });

    gsap.from('.official-logo-p3', {
        scale: 1.2,
        opacity: 0,
        duration: 1.5,
        ease: "back.out(1.7)",
        delay: introDelay + 0.8
    });

    // Fade in sections
    gsap.utils.toArray('.reveal').forEach(section => {
        gsap.from(section, {
            scrollTrigger: {
                trigger: section,
                start: "top 80%",
            },
            opacity: 0,
            y: 50,
            duration: 1,
            ease: "power2.out"
        });
    });

    // Character entrance animation
    gsap.from('.char-card', {
        scrollTrigger: {
            trigger: '.characters-grid',
            start: "top 70%",
        },
        opacity: 0,
        x: -100,
        stagger: 0.2,
        duration: 1.2,
        ease: "expo.out"
    });

    // Header scroll effect
    window.addEventListener('scroll', () => {
        const nav = document.querySelector('nav');
        if (window.scrollY > 50) {
            nav.classList.add('py-4', 'bg-p3-dark');
            nav.classList.remove('py-6', 'bg-gradient-to-bottom');
        } else {
            nav.classList.add('py-6');
            nav.classList.remove('py-4', 'bg-p3-dark');
        }
    });
});

// Map Interaction Logic
const mapPins = document.querySelectorAll('.map-pin');
const mapPopup = document.getElementById('map-popup');
const mapPopupImg = document.getElementById('map-popup-img');
const mapPopupTitle = document.getElementById('map-popup-title');
const mapPopupDesc = document.getElementById('map-popup-desc');

// Location Data (Images can be replaced later)
const locationData = {
    gekkoukan: {
        title: "GEKKOUKAN HIGH",
        desc: "The private high school attended by the members of S.E.E.S.",
        img: "assets/images/mapisi/gekoukan highschool.png"
    },
    paulownia: {
        title: "PAULOWNIA MALL",
        desc: "A shopping mall with various facilities including a karaoke bar and arcade.",
        img: "assets/images/mapisi/paulownia mall.jpg"
    },
    station: {
        title: "IWATODAI STATION",
        desc: "The main train station of Tatsumi Port Island, bustling with activity.",
        img: "assets/images/mapisi/Iwatodai Station Strip Mall.png"
    },
    dorm: {
        title: "IWATODAI DORM",
        desc: "The dormitory where the protagonist and S.E.E.S. members reside.",
        img: "assets/images/mapisi/student.png" // Using student.png as dorm/school life placeholder
    },
    shrine: {
        title: "NAGANAKI SHRINE",
        desc: "An old shrine where you can pray, draw fortunes, or increase social links.",
        img: "assets/images/mapisi/naganaki.png"
    },
    port_station: {
        title: "PORT ISLAND STATION",
        desc: "A station near the cinema and alleyway. A popular spot for hanging out.",
        img: "assets/images/mapisi/Port Island Station.png"
    }
};

mapPins.forEach(pin => {
    pin.addEventListener('click', (e) => {
        // Prevent event bubbling if necessary
        e.stopPropagation();

        const location = e.currentTarget.getAttribute('data-location');
        const data = locationData[location];

        if (data) {
            mapPopupTitle.textContent = data.title;
            mapPopupDesc.textContent = data.desc;
            mapPopupImg.src = data.img;

            // Calculate position using offsetParent (more reliable)
            const pinTop = e.currentTarget.offsetTop;
            const pinLeft = e.currentTarget.offsetLeft;

            mapPopup.style.top = (pinTop - 120) + 'px'; // Position above pin
            mapPopup.style.left = (pinLeft - 100) + 'px'; // Center roughly
            mapPopup.style.transform = 'none';

            mapPopup.classList.remove('opacity-0', 'pointer-events-none');
        }
    });
});

// Character Slider Logic v5 (Interactive Unlock & Frame-Snap Logic)
let currentCharIndex = 0;
let charSliderUnlocked = false; // Must click Makoto first
const charSliderTrack = document.getElementById('char-slider-track');
const charSlides = document.querySelectorAll('.char-slide');
const charNavBtns = document.querySelectorAll('.char-nav-btn');
const charUnlockOverlay = document.getElementById('char-unlock-overlay');
const totalChars = charNavBtns.length;
let isAnimating = false;
let scrollAccumulator = 0;
const scrollThreshold = 40;

// 1. Initial Unlock Trigger
if (charUnlockOverlay) {
    charUnlockOverlay.addEventListener('click', () => {
        charUnlockOverlay.classList.add('unlocked');
        charSliderUnlocked = true;

        // Visual feedback - activate first slide fully
        if (charSlides[0]) charSlides[0].classList.add('active');
        switchCharacter(0); // Refresh visual state
    });
}

function switchCharacter(index) {
    if (index < 0 || index >= totalChars || (index === currentCharIndex && charSliderTrack.style.transform !== '')) return;

    isAnimating = true;
    currentCharIndex = index;

    const activeSlide = charSlides[index];
    const charSection = document.getElementById('characters');
    const groupTitle = document.getElementById('group-title');

    const nextColor = activeSlide.getAttribute('data-color');
    const nextTheme = activeSlide.getAttribute('data-theme');

    charSliderTrack.style.transform = `translateX(-${index * 100}%)`;
    charSection.style.backgroundColor = nextColor;
    groupTitle.textContent = nextTheme === 'strega' ? 'STREGA' : 'S.E.E.S.';

    charSlides.forEach(s => s.classList.remove('active'));
    activeSlide.classList.add('active');

    charNavBtns.forEach(btn => btn.classList.remove('active'));
    const activeBtn = document.querySelector(`.char-nav-btn[data-index="${index}"]`);
    if (activeBtn) activeBtn.classList.add('active');

    setTimeout(() => {
        isAnimating = false;
        scrollAccumulator = 0;
    }, 800);
}

// Global "Smart Capture" Scroll Logic
const charSection = document.getElementById('characters'); // This line was moved up from inside the old wheel listener
if (charSection) {
    charSection.addEventListener('wheel', (e) => {
        const atStart = currentCharIndex === 0;
        const atEnd = currentCharIndex === totalChars - 1;
        const rect = charSection.getBoundingClientRect();

        // Condition A: Animation in progress
        if (isAnimating) {
            if (e.cancelable) e.preventDefault();
            return;
        }

        // Condition B: Must be ALIGNED with screen frame (top of viewport)
        // If the section isn't basically at the top (with a small buffer), allow native vertical scroll
        if (Math.abs(rect.top) > 50) {
            return; // Exit and let browser scroll vertically
        }

        // Condition C: Must be UNLOCKED
        if (!charSliderUnlocked) {
            return; // Allow vertical scroll but DON'T switch characters
        }

        const delta = e.deltaY;
        scrollAccumulator += delta;

        // MODE: SCROLL DOWN (Next)
        if (delta > 0) {
            if (!atEnd) {
                if (e.cancelable) e.preventDefault();
                if (Math.abs(scrollAccumulator) >= scrollThreshold) {
                    switchCharacter(currentCharIndex + 1);
                }
            } else {
                scrollAccumulator = 0;
            }
        }

        // MODE: SCROLL UP (Prev)
        else if (delta < 0) {
            if (!atStart) {
                if (e.cancelable) e.preventDefault();
                if (Math.abs(scrollAccumulator) >= scrollThreshold) {
                    switchCharacter(currentCharIndex - 1);
                }
            } else {
                scrollAccumulator = 0;
            }
        }
    }, { passive: false });
}

// Close popup when clicking elsewhere
document.addEventListener('click', (e) => {
    if (mapPopup && !e.target.closest('.map-pin') && !e.target.closest('#map-popup')) {
        mapPopup.classList.add('opacity-0', 'pointer-events-none');
    }
});

// Character Modal Functions
function openCharModal(charData) {
    const modal = document.getElementById('charModal');
    document.getElementById('modalCharImage').src = charData.image_url;
    document.getElementById('modalCharName').textContent = charData.name;
    document.getElementById('modalCharRole').textContent = charData.role || 'Character';
    document.getElementById('modalCharPersona').textContent = charData.persona || 'N/A';
    document.getElementById('modalCharDesc').textContent = charData.description || 'No description available.';

    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeCharModal() {
    const modal = document.getElementById('charModal');
    modal.classList.remove('active');
    document.body.style.overflow = 'auto';
}

// Close modal when clicking outside the content
document.addEventListener('click', (e) => {
    const modal = document.getElementById('charModal');
    if (e.target === modal) {
        closeCharModal();
    }
});
// Game Feature Tab Switching Logic
function switchTab(tabId) {
    // Hide all contents
    document.querySelectorAll('.feature-tab-content').forEach(content => {
        content.classList.add('hidden');
        content.classList.remove('active');
    });

    // Deactivate all buttons
    document.querySelectorAll('.feature-nav-btn').forEach(btn => {
        btn.classList.remove('active');
    });

    // Show selected content
    const activeContent = document.getElementById('tab-' + tabId);
    if (activeContent) {
        activeContent.classList.remove('hidden');
        setTimeout(() => activeContent.classList.add('active'), 10);
    }

    // Activate selected button
    const activeBtn = document.querySelector(`.feature-nav-btn[data-tab="${tabId}"]`);
    if (activeBtn) {
        activeBtn.classList.add('active');
    }

    // Scroll back to top of content area on mobile
    if (window.innerWidth < 1024) {
        window.scrollTo({ top: document.getElementById('game-features').offsetTop - 80, behavior: 'smooth' });
    }
}

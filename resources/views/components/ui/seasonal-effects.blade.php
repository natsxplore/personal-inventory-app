@props([
    'headerSelector' => null,
    'infoSelector' => null,
    'occasion' => null, // auto|newyear|valentines|spring|summer|autumn|halloween|christmas
    'maxParticles' => null,
])

@php
    $resolvedHeaderSelector = $headerSelector ?? config('seasonal.header_selector', '#dashHeader');
    $resolvedInfoSelector = $infoSelector ?? config('seasonal.info_selector', '#dashHeaderInfo');
    $resolvedOccasion = $occasion ?? config('seasonal.occasion', 'auto');
    $resolvedMaxParticles = $maxParticles ?? config('seasonal.max_particles', 34);
@endphp

<div id="seasonCanvas" aria-hidden="true"></div>

@push('styles')
<style>
#seasonCanvas {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    z-index: 50;
    overflow: hidden;
}

.season-header-accent {
    position: absolute;
    inset: 0;
    pointer-events: none;
    overflow: hidden;
    border-radius: inherit;
}

.season-banner {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.06em;
    margin-top: 6px;
    opacity: 0;
    transform: translateY(4px);
    transition: opacity .5s ease, transform .5s ease;
}

.season-banner.visible {
    opacity: 1;
    transform: translateY(0);
}

.sp {
    position: absolute;
    pointer-events: none;
    animation: sp-fall linear infinite;
    will-change: transform, opacity;
}

@keyframes sp-fall {
    0% { transform: translateY(-40px) rotate(0deg); opacity: 1; }
    80% { opacity: 1; }
    100% { transform: translateY(110vh) rotate(720deg); opacity: 0; }
}
</style>
@endpush

@push('scripts')
<script>
(function () {
    const canvas = document.getElementById('seasonCanvas');
    if (!canvas) return;

    const headerSelector = @json($resolvedHeaderSelector);
    const infoSelector = @json($resolvedInfoSelector);
    const forcedOccasion = String(@json($resolvedOccasion) || 'auto').toLowerCase();
    const maxParticles = Number(@json($resolvedMaxParticles)) || 34;

    const header = document.querySelector(headerSelector);
    const infoRoot = document.querySelector(infoSelector);
    if (!header || !infoRoot) return;

    const month = new Date().getMonth(); // 0..11
    const monthMap = {
        0: 'newyear', // January
        1: 'valentines', // February
        2: 'spring', // March
        3: 'spring', // April
        4: 'summer', // May
        5: 'summer', // June
        6: 'summer', // July
        7: 'summer', // August
        8: 'autumn', // September
        9: 'halloween', // October
        10: 'autumn', // November
        11: 'christmas', // December
    };
    const resolved = forcedOccasion === 'auto' ? (monthMap[month] || 'autumn') : forcedOccasion;

    const themes = {
        newyear: {
            label: 'Happy New Year',
            icon: '🎊',
            bannerBg: '#fef3c7',
            bannerColor: '#92400e',
            headerOverlay: 'linear-gradient(135deg,rgba(251,191,36,.18) 0%,transparent 60%)',
            chars: ['■', '▲', '●', '◆', '▬'],
            colors: ['#f59e0b', '#3b82f6', '#ef4444', '#22c55e', '#ec4899'],
        },
        valentines: {
            label: "Happy Valentine's",
            icon: '💝',
            bannerBg: '#fce7f3',
            bannerColor: '#9d174d',
            headerOverlay: 'linear-gradient(135deg,rgba(236,72,153,.18) 0%,transparent 60%)',
            chars: ['♥', '❤', '♡'],
            colors: ['#f43f5e', '#ec4899', '#be185d'],
        },
        spring: {
            label: 'Happy Spring',
            icon: '🌸',
            bannerBg: '#fdf2f8',
            bannerColor: '#9d174d',
            headerOverlay: 'linear-gradient(135deg,rgba(249,168,212,.2) 0%,transparent 55%)',
            chars: ['✿', '❀', '✾'],
            colors: ['#fbcfe8', '#f9a8d4', '#f472b6'],
        },
        summer: {
            label: 'Summer Vibes',
            icon: '☀️',
            bannerBg: '#fefce8',
            bannerColor: '#713f12',
            headerOverlay: 'linear-gradient(135deg,rgba(250,204,21,.2) 0%,transparent 55%)',
            chars: ['•', '●', '◉'],
            colors: ['#fde68a', '#fcd34d', '#fbbf24'],
        },
        autumn: {
            label: 'Hello Autumn',
            icon: '🍂',
            bannerBg: '#fff7ed',
            bannerColor: '#7c2d12',
            headerOverlay: 'linear-gradient(135deg,rgba(234,88,12,.2) 0%,transparent 55%)',
            chars: ['◆', '▲', '❦', '✦'],
            colors: ['#dc2626', '#ea580c', '#d97706', '#65a30d'],
        },
        halloween: {
            label: 'Happy Halloween',
            icon: '🎃',
            bannerBg: '#1c1917',
            bannerColor: '#fb923c',
            headerOverlay: 'linear-gradient(135deg,rgba(251,146,60,.25) 0%,transparent 55%)',
            chars: ['🎃', '🦇', '👻', '🕸'],
            colors: ['#fb923c', '#fdba74', '#f97316'],
        },
        christmas: {
            label: 'Merry Christmas',
            icon: '🎄',
            bannerBg: '#f0fdf4',
            bannerColor: '#14532d',
            headerOverlay: 'linear-gradient(135deg,rgba(34,197,94,.2) 0%,transparent 55%)',
            chars: ['❄', '❅', '✦'],
            colors: ['#ffffff', '#e0f2fe', '#22c55e'],
        },
    };

    const theme = themes[resolved] || themes.autumn;

    const accent = document.createElement('div');
    accent.className = 'season-header-accent';
    accent.style.background = theme.headerOverlay;
    header.classList.add('relative', 'overflow-hidden');
    header.prepend(accent);

    const banner = document.createElement('div');
    banner.className = 'season-banner';
    banner.style.background = theme.bannerBg;
    banner.style.color = theme.bannerColor;
    banner.textContent = `${theme.icon} ${theme.label}`;
    infoRoot.appendChild(banner);
    setTimeout(() => banner.classList.add('visible'), 300);

    function rand(min, max) {
        return Math.random() * (max - min) + min;
    }

    function spawn() {
        const el = document.createElement('div');
        el.className = 'sp';
        el.textContent = theme.chars[Math.floor(Math.random() * theme.chars.length)];
        el.style.left = `${rand(0, 100)}vw`;
        el.style.color = theme.colors[Math.floor(Math.random() * theme.colors.length)];
        el.style.fontSize = `${rand(10, 22)}px`;
        el.style.animationDuration = `${rand(5, 10)}s`;
        el.style.animationDelay = `${rand(0, 2)}s`;
        canvas.appendChild(el);
        el.addEventListener('animationend', () => el.remove(), { once: true });
    }

    for (let i = 0; i < Math.min(8, maxParticles); i += 1) {
        setTimeout(spawn, i * 80);
    }

    const interval = window.setInterval(() => {
        if (canvas.children.length < maxParticles) spawn();
    }, 220);

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) window.clearInterval(interval);
    }, { once: true });
})();
</script>
@endpush

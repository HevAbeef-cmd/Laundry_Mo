<style>
    .washer-rain {
        position: fixed;
        inset: 0;
        overflow: hidden;
        pointer-events: none;
        z-index: 0;
    }
    .washer-drop {
        position: absolute;
        top: -60px;
        color: var(--text-main);
        opacity: 0.14;
        will-change: transform;
        animation: washer-fall linear infinite;
    }
    [data-bs-theme="dark"] .washer-drop,
    [data-theme="dark"] .washer-drop {
        opacity: 0.18;
    }
    @keyframes washer-fall {
        0% { transform: translateY(-60px) rotate(0deg); }
        100% { transform: translateY(calc(100vh + 80px)) rotate(360deg); }
    }
    @media (prefers-reduced-motion: reduce) {
        .washer-rain { display: none; }
    }
</style>

<div class="washer-rain" aria-hidden="true">
    @php
        $washers = [
            ['left' => '2%',  'size' => 26, 'dur' => '13s', 'delay' => '-2s'],
            ['left' => '6%',  'size' => 36, 'dur' => '19s', 'delay' => '-11s'],
            ['left' => '9%',  'size' => 22, 'dur' => '10s', 'delay' => '-6s'],
            ['left' => '13%', 'size' => 32, 'dur' => '16s', 'delay' => '-1s'],
            ['left' => '17%', 'size' => 40, 'dur' => '21s', 'delay' => '-15s'],
            ['left' => '20%', 'size' => 24, 'dur' => '12s', 'delay' => '-8s'],
            ['left' => '24%', 'size' => 34, 'dur' => '17s', 'delay' => '-4s'],
            ['left' => '28%', 'size' => 28, 'dur' => '14s', 'delay' => '-12s'],
            ['left' => '31%', 'size' => 38, 'dur' => '20s', 'delay' => '-7s'],
            ['left' => '35%', 'size' => 20, 'dur' => '9s',  'delay' => '-3s'],
            ['left' => '39%', 'size' => 32, 'dur' => '15s', 'delay' => '-13s'],
            ['left' => '42%', 'size' => 26, 'dur' => '11s', 'delay' => '-9s'],
            ['left' => '46%', 'size' => 42, 'dur' => '22s', 'delay' => '-5s'],
            ['left' => '50%', 'size' => 28, 'dur' => '13s', 'delay' => '-16s'],
            ['left' => '53%', 'size' => 36, 'dur' => '18s', 'delay' => '-2s'],
            ['left' => '57%', 'size' => 22, 'dur' => '10s', 'delay' => '-10s'],
            ['left' => '61%', 'size' => 34, 'dur' => '16s', 'delay' => '-6s'],
            ['left' => '64%', 'size' => 26, 'dur' => '12s', 'delay' => '-14s'],
            ['left' => '68%', 'size' => 40, 'dur' => '20s', 'delay' => '-1s'],
            ['left' => '72%', 'size' => 24, 'dur' => '11s', 'delay' => '-8s'],
            ['left' => '75%', 'size' => 32, 'dur' => '15s', 'delay' => '-17s'],
            ['left' => '79%', 'size' => 28, 'dur' => '14s', 'delay' => '-4s'],
            ['left' => '83%', 'size' => 38, 'dur' => '19s', 'delay' => '-11s'],
            ['left' => '86%', 'size' => 22, 'dur' => '10s', 'delay' => '-7s'],
            ['left' => '90%', 'size' => 34, 'dur' => '17s', 'delay' => '-15s'],
            ['left' => '93%', 'size' => 28, 'dur' => '13s', 'delay' => '-3s'],
            ['left' => '96%', 'size' => 36, 'dur' => '18s', 'delay' => '-9s'],
        ];
    @endphp
    @foreach($washers as $w)
        <div class="washer-drop" style="left: {{ $w['left'] }}; width: {{ $w['size'] }}px; height: {{ $w['size'] }}px; animation-duration: {{ $w['dur'] }}; animation-delay: {{ $w['delay'] }};">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="100%" height="100%">
                <rect x="3" y="2" width="18" height="20" rx="2.5"/>
                <line x1="3" y1="6.5" x2="21" y2="6.5"/>
                <circle cx="6.5" cy="4.25" r="0.75" fill="currentColor"/>
                <circle cx="9.5" cy="4.25" r="0.75" fill="currentColor"/>
                <circle cx="12" cy="14" r="4.5"/>
                <path d="M9.5 14c1-1.2 2-1.2 2.5 0s1.5 1.2 2.5 0"/>
            </svg>
        </div>
    @endforeach
</div>

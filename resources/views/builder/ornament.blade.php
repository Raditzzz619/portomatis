<div class="hero-ornament" aria-hidden="true">
    <svg viewBox="0 0 200 180" fill="none" focusable="false">
        @switch($draft['template'] ?? 'minimalist')
            @case('web')
                <rect x="18" y="24" width="164" height="124" rx="12" class="ornament-fill"/>
                <path d="M18 52h164M34 38h1m10 0h1m10 0h1M70 76 50 94l20 18m60-36 20 18-20 18m-21-42-18 48"/>
                <path d="M142 160h40m-20-20v40"/>
                @break
            @case('android')
                <rect x="20" y="22" width="160" height="136" rx="8" class="ornament-fill"/>
                <path d="M38 42h78v50H38zM126 42h36v50h-36zM38 104h124v34H38z"/>
                <path d="M48 54h48m-48 12h36m-36 12h56m-16 36h48m-48 12h34"/>
                @break
            @case('graphic')
                <path d="m100 14 12 39 36-19-19 36 39 12-39 12 19 36-36-19-12 39-12-39-36 19 19-36-39-12 39-12-19-36 36 19Z" class="ornament-fill"/>
                <circle cx="100" cy="82" r="22"/>
                <path d="m154 132 24 24m0-24-24 24M20 140h36v28H20z"/>
                @break
            @case('product')
                <rect x="25" y="38" width="130" height="104" rx="18" class="ornament-fill"/>
                <circle cx="56" cy="69" r="12"/><path d="M82 64h48M82 76h28M44 104h92m-92 16h58"/>
                <path d="m150 112 28 18-17 3-6 17Z" class="ornament-fill"/>
                <path d="M154 16v20m-10-10h20"/>
                @break
            @case('photography')
                <rect x="34" y="18" width="132" height="144" rx="4" class="ornament-fill"/>
                <path d="M34 18h42v144H34zM92 48h56m-56 14h44m-44 24h56m-56 14h42m-42 24h56m-56 14h36"/>
                <circle cx="55" cy="46" r="9"/><path d="M46 76h18m-18 10h18m-18 10h18"/>
                @break
            @case('data')
                <rect x="20" y="24" width="160" height="132" rx="12" class="ornament-fill"/>
                <path d="M40 48h42m-42 84h120"/>
                <path d="M48 116V92h20v24m20 0V76h20v40m20 0V60h20v56M44 80l48-24 46-18"/>
                <circle cx="44" cy="80" r="3"/><circle cx="92" cy="56" r="3"/><circle cx="138" cy="38" r="3"/>
                @break
            @case('modern')
                <path d="M48 150V76a52 52 0 0 1 104 0v74Z" class="ornament-fill"/>
                <path d="M64 150V80a36 36 0 0 1 72 0v70M30 150h140M156 40v24m-12-12h24"/>
                @break
            @case('tech')
                <rect x="36" y="18" width="128" height="144" rx="4" class="ornament-fill"/>
                <path d="M36 18h36v144H36zM88 46h58m-58 14h42m-42 28h58m-58 14h48m-48 28h58"/>
                <path d="M46 42h16m-16 12h16m-16 12h16"/>
                @break
            @default
                <path d="M24 154h152M38 154V72l34-24v106M82 154V34h42v120m10 0V64l28 18v72"/>
                <path d="M50 90h10m-10 18h10m-10 18h10m26-74h10m12 0h10m-32 18h10m12 0h10m-32 18h10m12 0h10m0 18h28m-28 18h28"/>
                <path d="M92 154v-28h22v28"/>
        @endswitch
    </svg>
</div>

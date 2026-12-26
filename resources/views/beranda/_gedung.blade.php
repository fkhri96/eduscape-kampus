{{-- Ilustrasi gedung kampus. Otomatis diganti foto kalau public/images/beranda/hero.jpg ada. --}}
<svg class="hero-gambar" viewBox="0 0 760 520" preserveAspectRatio="xMaxYMax meet" aria-hidden="true" focusable="false">
    <path d="M0 520 Q190 330 420 366 T760 300 V520 Z" fill="#1E5A41"/>

    {{-- Gedung utama --}}
    <rect x="120" y="122" width="410" height="300" fill="#DFE9E3"/>
    <rect x="108" y="108" width="434" height="14" fill="#F7F9F8"/>
    @for ($lantai = 0; $lantai < 5; $lantai++)
        @foreach ([142, 180, 218, 346, 384, 422, 460, 498] as $kolom)
            <rect x="{{ $kolom }}" y="{{ 144 + $lantai * 55 }}" width="22" height="32" fill="#12412E"/>
        @endforeach
        <rect x="120" y="{{ 184 + $lantai * 55 }}" width="410" height="4" fill="#C3D3CA"/>
    @endfor

    {{-- Menara tangga dengan sirip emas --}}
    <rect x="256" y="62" width="74" height="360" fill="#F7F9F8"/>
    <rect x="248" y="50" width="90" height="12" fill="#DFE9E3"/>
    <rect x="266" y="78" width="10" height="282" fill="#EAB34B"/>
    <rect x="310" y="78" width="10" height="282" fill="#EAB34B"/>
    @for ($lantai = 0; $lantai < 5; $lantai++)
        <rect x="283" y="{{ 90 + $lantai * 55 }}" width="20" height="36" fill="#1E5A41"/>
    @endfor
    <rect x="246" y="370" width="94" height="8" fill="#D99E32"/>
    <rect x="272" y="378" width="42" height="44" fill="#0C2E20"/>

    {{-- Menara kaca bundar --}}
    <path d="M540 172 Q540 112 607 112 T674 172 Z" fill="#CFE1D7"/>
    <rect x="534" y="170" width="146" height="10" fill="#F7F9F8"/>
    <rect x="540" y="180" width="134" height="242" fill="#8DB8A3"/>
    @foreach ([562, 585, 607, 629, 652] as $x)
        <rect x="{{ $x - 1 }}" y="180" width="2" height="242" fill="#CFE1D7"/>
    @endforeach
    @foreach ([228, 278, 328, 378] as $y)
        <rect x="540" y="{{ $y }}" width="134" height="6" fill="#F7F9F8"/>
    @endforeach

    {{-- Halaman dan jalan masuk --}}
    <path d="M20 520 Q190 408 400 420 H760 V520 Z" fill="#0C2E20"/>
    <path d="M272 420 H314 L430 520 H210 Z" fill="#C3D3CA"/>

    {{-- Pohon --}}
    @foreach ([[96, 424, 1], [200, 436, .8], [388, 440, .9], [500, 448, 1.1], [712, 430, 1.35]] as [$x, $y, $skala])
        <g transform="translate({{ $x }} {{ $y }}) scale({{ $skala }})">
            <rect x="-4" y="-34" width="8" height="36" fill="#7A5A2A"/>
            <ellipse cx="0" cy="-62" rx="27" ry="37" fill="#2F7355"/>
            <path d="M0 -99 A27 37 0 0 1 0 -25 Z" fill="#276349"/>
        </g>
    @endforeach
</svg>

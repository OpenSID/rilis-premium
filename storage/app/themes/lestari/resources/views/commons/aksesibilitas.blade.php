@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp

{{--
    Accessibility panel markup for the Lestari theme, ported from the Cahya theme panel.

    Styles and behaviour live in assets/fitur/aksesibilitas/ (aksesibilitas.css and .js); both
    are loaded in <head> by commons/meta so saved settings apply before the first paint. Each
    feature button carries data-feature; the script turns it into the class a11y-<feature> on
    <html> and the stylesheet defines what that class does. Adding a feature means adding an
    entry below and its CSS rule.

    Shown or hidden through the `tampilkan_aksesibilitas` theme setting.
--}}

@php
    // Icon contents are inner SVG markup for a 24x24 view box, written here rather than taken
    // from user data, so printing them unescaped is safe.
    $a11yFeatures = [
        'contrast' => ['label' => 'Kontras +', 'icon' => '<path d="M12 2a10 10 0 100 20A10 10 0 0012 2zm0 18V4a8 8 0 010 16z" fill="currentColor"/>'],
        'highlight-links' => ['label' => 'Sorot Tautan', 'icon' => '<path d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07l-1.72 1.71M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71" stroke="currentColor" stroke-width="2" stroke-linecap="round" fill="none"/>'],
        'bigger-text' => ['label' => 'Perbesar Teks', 'icon' => '<text x="2" y="18" font-size="16" font-weight="bold" fill="currentColor">T</text><text x="11" y="21" font-size="11" font-weight="bold" fill="currentColor">T</text>'],
        'text-spacing' => ['label' => 'Spasi Teks', 'icon' => '<path d="M4 12h16M4 8l-2 4 2 4M20 8l2 4-2 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" fill="none"/>'],
        'pause-animations' => [
            'label' => 'Hentikan Animasi',
            'icon' => '<circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2" fill="none"/> <rect x="9" y="8" width="2.5" height="8" rx="1" fill="currentColor"/> <rect x="12.5" y="8" width="2.5" height="8" rx="1" fill="currentColor"/>',
        ],
        'hide-images' => [
            'label' => 'Sembunyikan Gambar',
            'icon' =>
                '<rect x="3" y="3" width="18" height="18" rx="2" stroke="currentColor" stroke-width="2" fill="none"/> <path d="M3 16l5-5 4 4 3-3 6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" fill="none"/> <line x1="4" y1="4" x2="20" y2="20" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>',
        ],
        'dyslexia' => ['label' => 'Ramah Disleksia', 'icon' => '<text x="2" y="18" font-size="16" font-weight="bold" font-style="italic" fill="currentColor">Df</text>'],
        'big-cursor' => ['label' => 'Kursor Besar', 'icon' => '<path d="M5 3l14 9-7 1-4 7z" stroke="currentColor" stroke-width="2" stroke-linejoin="round" fill="none"/>'],
        'line-height' => ['label' => 'Tinggi Baris', 'icon' => '<path d="M8 6h13M8 12h13M8 18h13M3 6l2-2-2-2M3 20l2-2-2-2" stroke="currentColor" stroke-width="2" stroke-linecap="round" fill="none"/>'],
        'text-align' => ['label' => 'Rata Kiri', 'icon' => '<path d="M3 6h18M3 10h18M3 14h18M3 18h12" stroke="currentColor" stroke-width="2" stroke-linecap="round" fill="none"/>'],
        'grayscale' => ['label' => 'Skala Abu', 'icon' => '<circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2" fill="none"/> <path d="M12 3a9 9 0 010 18" fill="currentColor" opacity=".3"/>'],
        'readable-font' => ['label' => 'Font Mudah Baca', 'icon' => '<path d="M4 20l4-10 4 10M6 15h4M14 4v16M11 4h6" stroke="currentColor" stroke-width="2" stroke-linecap="round" fill="none"/>'],
        'reading-mask' => [
            'label' => 'Masker Baca',
            'icon' => '<rect x="2" y="3" width="20" height="6" rx="1" fill="currentColor" opacity=".35"/> <rect x="2" y="15" width="20" height="6" rx="1" fill="currentColor" opacity=".35"/> <path d="M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>',
        ],
    ];
@endphp

<button
    id="a11yTrigger"
    class="a11y-trigger"
    type="button"
    aria-label="Buka Menu Aksesibilitas"
    aria-expanded="false"
    aria-haspopup="dialog"
    aria-controls="a11yPanel"
    title="Aksesibilitas (CTRL+U)"
>
    <svg class="a11y-trigger-icon" width="48" height="48" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <circle cx="30" cy="30" r="30" style="fill:var(--a11y-primary)" />
        <g fill="#FFFFFF" fill-rule="nonzero">
            <path
                d="M30,4.42857143 C44.12271,4.42857143 55.5714286,15.87729 55.5714286,30 C55.5714286,44.12271 44.12271,55.5714286 30,55.5714286 C15.87729,55.5714286 4.42857143,44.12271 4.42857143,30 C4.42857143,15.87729 15.87729,4.42857143 30,4.42857143 Z M30,6.42857143 C16.9818595,6.42857143 6.42857143,16.9818595 6.42857143,30 C6.42857143,43.0181405 16.9818595,53.5714286 30,53.5714286 C43.0181405,53.5714286 53.5714286,43.0181405 53.5714286,30 C53.5714286,16.9818595 43.0181405,6.42857143 30,6.42857143 Z M22.6575868,27.6261419 L22.658583,30.3611655 C20.6218177,31.4906958 19.2443182,33.6569764 19.2443182,36.1428571 C19.2443182,39.7939945 22.2158966,42.7556818 25.8833833,42.7556818 C28.7527502,42.7556818 31.1961394,40.9427798 32.1237124,38.4051699 L34.7269721,38.4048491 C33.7182634,42.3376144 30.1405913,45.2443182 25.8833833,45.2443182 C20.8433147,45.2443182 16.7556818,41.1702912 16.7556818,36.1428571 C16.7556818,32.2481439 19.2088656,28.9256159 22.6575868,27.6261419 Z M28.0333969,21.1428571 C28.5047002,21.1428571 28.9494534,21.2562373 29.3416941,21.4571217 C29.3983885,21.4833379 29.4540171,21.5136628 29.5077931,21.5486543 C29.6738574,21.6487388 29.8288945,21.7644228 29.9707824,21.8941642 L34.1841919,25.0793571 L38.3060186,25.0794675 C38.9502854,25.0794675 39.480191,25.5691064 39.5439125,26.1965614 L39.5503368,26.3237857 C39.5503368,27.0110037 38.9932366,27.5681039 38.3060186,27.5681039 L33.7666232,27.5681039 C33.4957878,27.5681039 33.2323473,27.4797393 33.0162919,27.316424 L30.8997121,25.716 L30.8997121,31.785 L36.8373534,32.7725019 C37.2142878,32.8351151 37.5415563,33.0674373 37.7249958,33.4026237 L42.025007,41.2597372 C42.354945,41.8625717 42.1337187,42.6187332 41.5308842,42.9486713 C41.3701284,43.0366547 41.1984692,43.0854443 41.0268969,43.0982552 L40.8983721,43.1011668 C40.4712671,43.0887117 40.061882,42.8564147 39.8419341,42.4545192 L36.1363969,35.6835714 L28.5031083,36.1046838 C28.4042925,36.1209198 28.3037738,36.1321185 28.2018265,36.1380066 L28.0333969,36.1428571 C26.4502702,36.1428571 25.1667121,34.8635714 25.1667121,33.2857143 L25.1667121,24 C25.1667121,22.4221429 26.4502702,21.1428571 28.0333969,21.1428571 Z M43.318835,24.6615953 C43.6698382,24.8376831 43.8116352,25.2649747 43.6355475,25.6159779 L41.2404323,30.3902636 C41.1198199,30.6306856 40.8738646,30.7824675 40.6048848,30.7824675 L35.5881864,30.7824675 C35.1954904,30.7824675 34.8771474,30.4641245 34.8771474,30.0714286 C34.8771474,29.6787326 35.1954904,29.3603896 35.5881864,29.3603896 L40.1661864,29.3601429 L42.3644525,24.9783078 C42.5405402,24.6273046 42.9678318,24.4855076 43.318835,24.6615953 Z M29.4667393,14 C31.049866,14 32.3334241,15.2792857 32.3334241,16.8571429 C32.3334241,18.435 31.049866,19.7142857 29.4667393,19.7142857 C27.8836126,19.7142857 26.6000545,18.435 26.6000545,16.8571429 C26.6000545,15.2792857 27.8836126,14 29.4667393,14 Z"
            />
        </g>
    </svg>
    <span id="a11yBadge" class="a11y-badge" hidden aria-hidden="true">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 10 10" width="10" height="10" fill="none">
            <circle cx="5" cy="5" r="5" fill="#22c55e" />
            <path d="M2.5 5l1.8 1.8 3.2-3.2" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    </span>
</button>

<div class="a11y-mask a11y-mask-top" aria-hidden="true"></div>
<div class="a11y-mask a11y-mask-bottom" aria-hidden="true"></div>

<div id="a11yPanel" class="a11y-panel" role="dialog" aria-modal="true" aria-labelledby="a11yTitle" hidden>
    <div class="a11y-header">
        <span id="a11yTitle">
            <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24"
                fill="currentColor"
                width="18"
                height="18"
                aria-hidden="true"
                style="vertical-align:-3px;margin-right:6px"
            >
                <circle cx="12" cy="4" r="2" />
                <path d="M19 9H5a1 1 0 000 2h5.5l-1.2 7.2a1 1 0 001.97.34L12 14l.73 4.54a1 1 0 001.97-.34L13.5 11H19a1 1 0 000-2z" />
            </svg>
            Menu Aksesibilitas
            <kbd>CTRL+U</kbd>
        </span>
        <button type="button" id="a11yClose" class="a11y-close" aria-label="Tutup">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="18" height="18" aria-hidden="true">
                <path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" />
            </svg>
        </button>
    </div>

    <div class="a11y-grid">
        @foreach ($a11yFeatures as $key => $feature)
            <button type="button" class="a11y-btn" data-feature="{{ $key }}" aria-pressed="false">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="28" height="28" aria-hidden="true">{!! $feature['icon'] !!}</svg>
                <span>{{ $feature['label'] }}</span>
            </button>
        @endforeach
    </div>

    <button type="button" id="a11yReset" class="a11y-reset">
        <svg
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24"
            width="16"
            height="16"
            fill="none"
            stroke="currentColor"
            stroke-width="2.5"
            stroke-linecap="round"
            aria-hidden="true"
        >
            <path d="M3 12a9 9 0 109-9H8M8 7l-5 2 2 5" />
        </svg>
        Reset Semua Pengaturan
    </button>

    <div class="a11y-move-section">
        <button type="button" id="a11yMoveToggle" class="a11y-move-toggle" aria-expanded="false" aria-controls="a11yMoveOptions">
            <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24"
                width="18"
                height="18"
                fill="none"
                stroke="#fff"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <circle cx="12" cy="12" r="3" />
                <path
                    d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-2 2 2 2 0 01-2-2v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83 0 2 2 0 010-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 01-2-2 2 2 0 012-2h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 010-2.83 2 2 0 012.83 0l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 012-2 2 2 0 012 2v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 0 2 2 0 010 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 012 2 2 2 0 01-2 2h-.09a1.65 1.65 0 00-1.51 1z"
                />
            </svg>
            <span class="a11y-move-label">Pindahkan/Sembunyikan Widget</span>
            <svg
                class="a11y-move-caret"
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24"
                width="14"
                height="14"
                fill="none"
                stroke="#fff"
                stroke-width="2.5"
                stroke-linecap="round"
                aria-hidden="true"
            >
                <path d="M6 9l6 6 6-6" />
            </svg>
        </button>
        <div id="a11yMoveOptions" class="a11y-move-options" hidden>
            <label class="a11y-radio-label">
                <input type="radio" name="a11yPosition" value="left" checked>
                <span class="a11y-radio-text">Kiri</span>
                <span class="a11y-radio-custom"></span>
            </label>
            <label class="a11y-radio-label">
                <input type="radio" name="a11yPosition" value="right">
                <span class="a11y-radio-text">Kanan</span>
                <span class="a11y-radio-custom"></span>
            </label>
            <label class="a11y-radio-label">
                <input type="radio" name="a11yPosition" value="hide">
                <span class="a11y-radio-text">Sembunyikan</span>
                <span class="a11y-radio-custom"></span>
            </label>
        </div>
    </div>
</div>

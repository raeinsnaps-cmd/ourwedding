@php
    $defaultPrimary = '#7A1318';
    $defaultSecondary = '#D4AF37';
    $defaultAccent = '#141110';
    $defaultBg = '#FBF6EE';
    $defaultText = '#1C1615';
    $defaultHeadingFont = 'Playfair Display';
    $defaultBodyFont = 'Plus Jakarta Sans';
    $defaultCoverAsset = 'images/minang-cover.svg';
    extract(\App\Support\WeddingHelper::prepareTemplateVars(get_defined_vars()));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    @include('templates.partials.invitation-core-head')
    <style>
        /* =========================================================
           TEMPLATE 2: GRAND SONGKET & MARAWA (Asymmetric Luxury Grid)
           Palet: Merah Marun Crimson, Emas Metalik, Hitam Elegan
           ========================================================= */
        .minang-songket-canvas {
            background-color: #FBF6EE;
            background-image:
                url("data:image/svg+xml,%3Csvg width='56' height='56' viewBox='0 0 56 56' xmlns='http://www.w3.org/2000/svg'%3E%3Cpolygon points='28,4 52,28 28,52 4,28' fill='none' stroke='%23D4AF37' stroke-opacity='0.14' stroke-width='1.2'/%3E%3Cpolygon points='28,14 42,28 28,42 14,28' fill='none' stroke='%237A1318' stroke-opacity='0.07' stroke-width='1'/%3E%3Ccircle cx='28' cy='28' r='2' fill='%23D4AF37' fill-opacity='0.22'/%3E%3C/svg%3E");
        }

        /* Garis Tri-Warna Marawa Minang (Hitam - Merah - Emas) */
        .marawa-ribbon {
            height: 6px;
            background: linear-gradient(90deg, #141110 0%, #141110 33.3%, #7A1318 33.3%, #7A1318 66.6%, #D4AF37 66.6%, #D4AF37 100%);
        }

        /* Kartu Informasi Berbingkai Emas Metalik */
        .minang-luxury-card {
            background: #FFFDF9;
            border: 1.5px solid #D4AF37;
            box-shadow: inset 0 0 0 4px #FFFDF9, inset 0 0 0 5px rgba(212, 175, 55, 0.35), 0 14px 36px rgba(20, 17, 16, 0.08);
        }

        /* Bingkai Foto Ukiran Kaluak Paku / Suntiang */
        .minang-carved-frame {
            position: relative;
            padding: 10px;
            background: linear-gradient(145deg, #F3D97C 0%, #B8862D 45%, #7A1318 100%);
            border-radius: 32px 6px 32px 6px;
            box-shadow: 0 16px 34px rgba(122, 19, 24, 0.22);
        }

        .metallic-gold-text {
            background: linear-gradient(90deg, #B8862D, #F7E199, #D4AF37, #F7E199);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="tpl-body cover-lock minang-songket-canvas" data-particle-theme="minang">
@include('templates.partials.demo-back-button')

{{-- =========================================================
     1. OPENING COVER: GRAND MARAWA ZOOM-OUT REVEAL
     ========================================================= --}}
<section id="invitation-cover" data-open-effect="zoom"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
         style="background: radial-gradient(circle at top center, #7A1318 0%, #2D070A 52%, #141110 100%);">
    <div class="relative max-w-lg w-full rounded-[28px] overflow-hidden text-center text-[#FBF6EE] border-2 shadow-2xl my-auto"
         style="border-color: #D4AF37; background: linear-gradient(175deg, rgba(20,17,16,0.94), rgba(92,15,20,0.92));">
        <div class="marawa-ribbon"></div>

        <div class="p-6 sm:p-10">
            @if($isDemoMode)
                <span class="inline-block mb-3 px-3.5 py-1 rounded-full text-[10px] font-semibold tracking-[0.22em] uppercase bg-[#D4AF37]/15 text-[#F3D97C] border border-[#D4AF37]/40">
                    Mode Demo · Grand Songket &amp; Marawa
                </span>
            @endif

            {{-- Siluet Atap Rumah Gadang Bagonjong (5 Gonjong) --}}
            <div class="w-48 mx-auto mb-3 animate-float-slow">
                <svg viewBox="0 0 280 115" class="w-full h-auto" aria-hidden="true">
                    <path d="M14,92 Q50,66 60,12 Q82,56 106,68 Q120,38 128,8 Q134,36 140,46 Q146,36 152,8 Q160,38 174,68 Q198,56 220,12 Q230,66 266,92 L240,98 L240,108 L40,108 L40,98 Z"
                          fill="#141110" stroke="#D4AF37" stroke-width="2.6"/>
                    <path d="M54,98 L226,98 M80,98 L80,108 M140,98 L140,108 M200,98 L200,108"
                          stroke="#D4AF37" stroke-width="1.5" stroke-opacity="0.75"/>
                </svg>
            </div>

            <p class="text-[11px] uppercase tracking-[0.34em] text-[#D4AF37] font-semibold mb-3">Baralek Gadang</p>

            <div class="w-32 h-32 mx-auto mb-4 rounded-2xl rotate-45 p-1 shadow-xl overflow-hidden border-2 border-[#D4AF37]" style="background: #141110;">
                <img src="{{ $coverImgUrl }}" alt="{{ $coupleTitle }}" class="w-full h-full object-cover -rotate-45 scale-125">
            </div>

            <h1 class="tpl-heading text-4xl sm:text-5xl font-bold leading-tight metallic-gold-text mt-4">
                {{ $groomNick }} &amp; {{ $brideNick }}
            </h1>

            @if(!empty($invitation->akad_datetime))
                <p class="text-xs tracking-[0.24em] uppercase mt-2 text-[#FBF6EE]/80">
                    {{ \Carbon\Carbon::parse($invitation->akad_datetime)->translatedFormat('d F Y') }}
                </p>
            @endif

            @if(!empty($guestNameDisplay))
                <div class="mt-5 px-4 py-3 rounded-2xl bg-black/40 border border-[#D4AF37]/50">
                    <p class="text-[10px] uppercase tracking-[0.22em] text-[#FBF6EE]/70">Kepada Yth. Bapak/Ibu/Saudara/i</p>
                    <p class="tpl-heading text-xl font-semibold mt-0.5 text-[#F3D97C]">{{ $guestNameDisplay }}</p>
                </div>
            @endif

            <div class="mt-6">
                <button type="button" onclick="openInvitation()"
                        class="w-full sm:w-auto px-8 py-3.5 rounded-full font-bold text-sm shadow-xl transition hover:scale-[1.03] btn-shimmer cursor-pointer"
                        style="background: linear-gradient(135deg, #D4AF37, #F5DF8D); color: #141110;">
                    ✉ Buka Undangan
                </button>
            </div>
        </div>
        <div class="marawa-ribbon"></div>
    </div>
</section>

{{-- =========================================================
     2. KONTEN UTAMA (ASYMMETRIC LUXURY GRID)
     ========================================================= --}}
<main id="invitation-main" class="hidden">
    <div class="marawa-ribbon sticky top-0 z-30"></div>

    {{-- HERO ASYMMETRIC BENTO GRID --}}
    <header class="relative py-14 sm:py-20 px-4 sm:px-6 text-[#FBF6EE] overflow-hidden"
            style="background: linear-gradient(135deg, #141110 0%, #580D12 55%, #141110 100%);">
        <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            {{-- Panel Kiri (7 Cols): Judul Megah & Ayat --}}
            <div class="lg:col-span-7 rounded-3xl p-7 sm:p-10 border border-[#D4AF37]/50 bg-black/35 backdrop-blur-sm flex flex-col justify-between" data-aos="fade-right">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-4">
                        <span class="px-3 py-1 rounded-full text-[10px] uppercase tracking-[0.28em] font-bold bg-[#7A1318] text-[#F3D97C] border border-[#D4AF37]/40">
                            Aleak Basamo · Minangkabau
                        </span>
                        <svg viewBox="0 0 140 50" class="w-20 h-auto text-[#D4AF37]" aria-hidden="true">
                            <path d="M10,42 Q32,28 38,8 Q54,28 70,34 Q86,28 102,8 Q108,28 130,42 Z" fill="none" stroke="currentColor" stroke-width="2"/>
                        </svg>
                    </div>
                    <h2 class="tpl-heading text-4xl sm:text-6xl font-bold leading-tight metallic-gold-text">
                        {{ $groomNick }} <span class="italic font-normal">&amp;</span> {{ $brideNick }}
                    </h2>
                    <p class="mt-4 text-sm sm:text-base text-[#FBF6EE]/85 leading-relaxed max-w-xl">
                        "Bulek aia dek pambuluah, bulek kato dek mufakaik. Dengan memohon rahmat dan ridho Allah SWT, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri hari bahagia kami."
                    </p>
                </div>

                {{-- 4 Diamond Countdown Tiles --}}
                <div class="mt-8 grid grid-cols-4 gap-3 sm:gap-5 pt-6 border-t border-[#D4AF37]/30">
                    @foreach([['cd-days', 'Hari'], ['cd-hours', 'Jam'], ['cd-minutes', 'Menit'], ['cd-seconds', 'Detik']] as [$id, $lbl])
                        <div class="rounded-2xl py-3 px-2 bg-[#7A1318]/45 border border-[#D4AF37]/50 text-center">
                            <div id="{{ $id }}" class="tpl-heading text-2xl sm:text-3xl font-bold text-[#F3D97C]">00</div>
                            <div class="text-[10px] uppercase tracking-widest text-[#FBF6EE]/80 mt-0.5">{{ $lbl }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Panel Kanan (5 Cols): Foto Sampul Ukiran Minang --}}
            <div class="lg:col-span-5 flex flex-col justify-center" data-aos="fade-left">
                <div class="minang-carved-frame aspect-[4/5] max-h-[440px] w-full overflow-hidden">
                    <img src="{{ $coverImgUrl }}" alt="{{ $coupleTitle }}" class="w-full h-full object-cover rounded-[24px]">
                </div>
            </div>
        </div>
    </header>

    {{-- DIVIDER ORNAMEN PUCUAK RABUANG (PUCUNG REBUNG) --}}
    <div class="w-full overflow-hidden bg-[#141110] py-1" style="color: #D4AF37;">
        <svg viewBox="0 0 1200 36" preserveAspectRatio="none" class="w-full h-6">
            <path d="M0,36 L25,4 L50,36 L75,4 L100,36 L125,4 L150,36 L175,4 L200,36 L225,4 L250,36 L275,4 L300,36 L325,4 L350,36 L375,4 L400,36 L425,4 L450,36 L475,4 L500,36 L525,4 L550,36 L575,4 L600,36 L625,4 L650,36 L675,4 L700,36 L725,4 L750,36 L775,4 L800,36 L825,4 L850,36 L875,4 L900,36 L925,4 L950,36 L975,4 L1000,36 L1025,4 L1050,36 L1075,4 L1100,36 L1125,4 L1150,36 L1175,4 L1200,36"
                  fill="none" stroke="currentColor" stroke-width="2.2"/>
        </svg>
    </div>

    {{-- MEMPELAI: ASYMMETRIC LUXURY BENTO GRID --}}
    <section class="py-16 px-4 sm:px-6 max-w-6xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4" data-aos="fade-up">
            <div>
                <p class="text-xs uppercase tracking-[0.28em] font-bold text-[#7A1318]">Assalamu'alaikum Warahmatullahi Wabarakatuh</p>
                <h2 class="tpl-heading text-3xl sm:text-5xl font-bold text-[#141110] mt-1">Marapulai &amp; Anak Daro</h2>
            </div>
            <p class="text-sm text-[#5A4B49] max-w-md">
                Maha Suci Allah yang telah menciptakan makhluk-Nya berpasang-pasangan, mempertemukan dua keluarga besar dalam ikatan suci.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            {{-- Marapulai (7 cols asymmetric) --}}
            <div class="lg:col-span-7 minang-luxury-card rounded-3xl p-6 sm:p-8 flex flex-col sm:flex-row items-center gap-6" data-aos="fade-up" data-aos-delay="40">
                <div class="minang-carved-frame w-44 h-56 shrink-0">
                    <img src="{{ $groomPhotoUrl }}" alt="{{ $invitation->groom_full_name ?? 'Mempelai Pria' }}"
                         class="w-full h-full object-cover rounded-[22px]">
                </div>
                <div class="text-center sm:text-left">
                    <span class="inline-block px-3 py-1 rounded-full text-[10px] uppercase tracking-[0.22em] font-bold bg-[#141110] text-[#D4AF37]">Marapulai</span>
                    <h3 class="tpl-heading text-2xl sm:text-3xl font-bold text-[#7A1318] mt-2">{{ $invitation->groom_full_name ?? $groomNick }}</h3>
                    @if(!empty($invitation->groom_nickname))
                        <p class="text-xs font-semibold text-[#8E6F20] mt-0.5">({{ $invitation->groom_nickname }})</p>
                    @endif
                    <div class="mt-4 pt-3 border-t border-[#D4AF37]/40 text-sm text-[#5A4B49]">
                        <p>Putra dari Bapak <strong class="text-[#141110]">{{ $invitation->groom_father_name ?: '-' }}</strong></p>
                        <p>&amp; Ibu <strong class="text-[#141110]">{{ $invitation->groom_mother_name ?: '-' }}</strong></p>
                    </div>
                </div>
            </div>

            {{-- Kartu Adat Minang Quote (5 cols) --}}
            <div class="lg:col-span-5 rounded-3xl p-7 text-[#FBF6EE] border-2 border-[#D4AF37] flex flex-col justify-between shadow-lg"
                 style="background: linear-gradient(145deg, #7A1318 0%, #3E090C 100%);" data-aos="fade-up" data-aos-delay="100">
                <div>
                    <span class="text-xs uppercase tracking-[0.28em] text-[#F3D97C] font-semibold">Petatah Petitih Adat</span>
                    <p class="tpl-heading text-xl sm:text-2xl italic leading-relaxed mt-3 text-[#FBF6EE]">
                        "Sacinto bak aua jo tabiang, sanda manyanda bak pucuak jo urek, sahino samalu dalam mahligai rumah tangga."
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t border-[#D4AF37]/40 flex items-center justify-between text-xs text-[#F3D97C]">
                    <span>Ranah Minang Royal</span>
                    <span>✦ ✦ ✦</span>
                </div>
            </div>

            {{-- Kartu Ringkas Marawa (5 cols) --}}
            <div class="lg:col-span-5 rounded-3xl p-7 bg-[#141110] text-[#FBF6EE] border border-[#D4AF37] flex flex-col justify-center text-center" data-aos="fade-up" data-aos-delay="120">
                <svg viewBox="0 0 220 75" class="w-40 mx-auto mb-3 text-[#D4AF37]" aria-hidden="true">
                    <path d="M16,64 Q44,44 52,10 Q72,40 94,48 Q106,24 110,6 Q114,24 126,48 Q148,40 168,10 Q176,44 204,64 Z" fill="none" stroke="currentColor" stroke-width="2.2"/>
                </svg>
                <p class="text-xs uppercase tracking-[0.28em] text-[#D4AF37]">Dua Hati Satu Adat</p>
                <p class="tpl-heading text-2xl font-bold mt-1 metallic-gold-text">{{ $groomNick }} &amp; {{ $brideNick }}</p>
            </div>

            {{-- Anak Daro (7 cols asymmetric) --}}
            <div class="lg:col-span-7 minang-luxury-card rounded-3xl p-6 sm:p-8 flex flex-col sm:flex-row-reverse items-center gap-6" data-aos="fade-up" data-aos-delay="160">
                <div class="minang-carved-frame w-44 h-56 shrink-0">
                    <img src="{{ $bridePhotoUrl }}" alt="{{ $invitation->bride_full_name ?? 'Mempelai Wanita' }}"
                         class="w-full h-full object-cover rounded-[22px]">
                </div>
                <div class="text-center sm:text-right">
                    <span class="inline-block px-3 py-1 rounded-full text-[10px] uppercase tracking-[0.22em] font-bold bg-[#7A1318] text-[#F3D97C]">Anak Daro</span>
                    <h3 class="tpl-heading text-2xl sm:text-3xl font-bold text-[#7A1318] mt-2">{{ $invitation->bride_full_name ?? $brideNick }}</h3>
                    @if(!empty($invitation->bride_nickname))
                        <p class="text-xs font-semibold text-[#8E6F20] mt-0.5">({{ $invitation->bride_nickname }})</p>
                    @endif
                    <div class="mt-4 pt-3 border-t border-[#D4AF37]/40 text-sm text-[#5A4B49]">
                        <p>Putri dari Bapak <strong class="text-[#141110]">{{ $invitation->bride_father_name ?: '-' }}</strong></p>
                        <p>&amp; Ibu <strong class="text-[#141110]">{{ $invitation->bride_mother_name ?: '-' }}</strong></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- PEMBATAS PUCUAK RABUANG --}}
    <div class="w-full overflow-hidden py-2" style="color: #7A1318;">
        <svg viewBox="0 0 1200 28" preserveAspectRatio="none" class="w-full h-5">
            <path d="M0,28 L20,4 L40,28 L60,4 L80,28 L100,4 L120,28 L140,4 L160,28 L180,4 L200,28 L220,4 L240,28 L260,4 L280,28 L300,4 L320,28 L340,4 L360,28 L380,4 L400,28 L420,4 L440,28 L460,4 L480,28 L500,4 L520,28 L540,4 L560,28 L580,4 L600,28 L620,4 L640,28 L660,4 L680,28 L700,4 L720,28 L740,4 L760,28 L780,4 L800,28 L820,4 L840,28 L860,4 L880,28 L900,4 L920,28 L940,4 L960,28 L980,4 L1000,28 L1020,4 L1040,28 L1060,4 L1080,28 L1100,4 L1120,28 L1140,4 L1160,28 L1180,4 L1200,28"
                  fill="none" stroke="currentColor" stroke-width="1.8" stroke-opacity="0.45"/>
        </svg>
    </div>

    {{-- WAKTU & TEMPAT + EMBED MAPS --}}
    <section class="py-16 px-4 sm:px-6 bg-[#141110] text-[#FBF6EE]">
        <div class="max-w-5xl mx-auto">
            <div class="text-center mb-10" data-aos="fade-up">
                <p class="text-xs uppercase tracking-[0.3em] text-[#D4AF37] font-semibold">Rangkaian Acara</p>
                <h2 class="tpl-heading text-3xl sm:text-5xl font-bold metallic-gold-text mt-1">Waktu &amp; Tempat</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Akad Nikah (Dark Luxury Gold Card) --}}
                <div class="rounded-3xl p-7 border-2 border-[#D4AF37] bg-[#1D1816] flex flex-col justify-between shadow-2xl" data-aos="fade-up" data-aos-delay="50">
                    <div class="text-center">
                        <span class="inline-block px-4 py-1 rounded-full text-xs font-bold bg-[#D4AF37] text-[#141110] mb-4">💍 Akad Nikah</span>
                        @if(!empty($invitation->akad_datetime))
                            @php $akad = \Carbon\Carbon::parse($invitation->akad_datetime); @endphp
                            <p class="tpl-heading text-2xl font-bold text-[#FBF6EE]">{{ $akad->translatedFormat('l, d F Y') }}</p>
                            <p class="text-sm font-semibold mt-1 text-[#F3D97C]">Pukul {{ $akad->format('H:i') }} WIB - Selesai</p>
                        @else
                            <p class="text-sm text-[#FBF6EE]/70">Jadwal akan diinformasikan</p>
                        @endif
                        <p class="text-sm text-[#FBF6EE]/80 mt-3 leading-relaxed">{{ $invitation->akad_address ?: 'Lokasi Akad Nikah' }}</p>
                    </div>

                    @if(!empty($akadMapsEmbedUrl))
                        <div class="mt-5 rounded-2xl overflow-hidden border border-[#D4AF37]/50 h-44 bg-black">
                            <iframe src="{{ $akadMapsEmbedUrl }}" class="w-full h-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Peta Akad"></iframe>
                        </div>
                    @endif

                    @if(!empty($invitation->akad_maps_url))
                        <div class="mt-4 text-center">
                            <button type="button"
                                    data-maps-url="{{ $invitation->akad_maps_url }}"
                                    data-maps-title="{{ $invitation->akad_address ?: 'Lokasi Akad Nikah' }}"
                                    onclick="openMapsModal(this.dataset.mapsUrl, this.dataset.mapsTitle)"
                                    class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full text-xs font-bold bg-[#D4AF37] text-[#141110] btn-shimmer cursor-pointer">
                                📍 Buka Google Maps
                            </button>
                        </div>
                    @endif
                </div>

                {{-- Baralek / Resepsi (Crimson Royal Card) --}}
                <div class="rounded-3xl p-7 border-2 border-[#D4AF37] flex flex-col justify-between shadow-2xl"
                     style="background: linear-gradient(155deg, #7A1318 0%, #3E090C 100%);" data-aos="fade-up" data-aos-delay="120">
                    <div class="text-center">
                        <span class="inline-block px-4 py-1 rounded-full text-xs font-bold bg-[#141110] text-[#F3D97C] border border-[#D4AF37] mb-4">🏛️ Baralek / Resepsi</span>
                        @if(!empty($invitation->reception_datetime))
                            @php $resepsi = \Carbon\Carbon::parse($invitation->reception_datetime); @endphp
                            <p class="tpl-heading text-2xl font-bold text-[#FBF6EE]">{{ $resepsi->translatedFormat('l, d F Y') }}</p>
                            <p class="text-sm font-semibold mt-1 text-[#F3D97C]">Pukul {{ $resepsi->format('H:i') }} WIB - Selesai</p>
                        @else
                            <p class="text-sm text-[#FBF6EE]/70">Jadwal akan diinformasikan</p>
                        @endif
                        <p class="text-sm text-[#FBF6EE]/85 mt-3 leading-relaxed">{{ $invitation->reception_address ?: 'Lokasi Resepsi' }}</p>
                    </div>

                    @if(!empty($receptionMapsEmbedUrl))
                        <div class="mt-5 rounded-2xl overflow-hidden border border-[#D4AF37]/50 h-44 bg-black">
                            <iframe src="{{ $receptionMapsEmbedUrl }}" class="w-full h-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Peta Resepsi"></iframe>
                        </div>
                    @endif

                    @if(!empty($invitation->reception_maps_url))
                        <div class="mt-4 text-center">
                            <button type="button"
                                    data-maps-url="{{ $invitation->reception_maps_url }}"
                                    data-maps-title="{{ $invitation->reception_address ?: 'Lokasi Resepsi' }}"
                                    onclick="openMapsModal(this.dataset.mapsUrl, this.dataset.mapsTitle)"
                                    class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full text-xs font-bold bg-[#D4AF37] text-[#141110] btn-shimmer cursor-pointer">
                                📍 Buka Google Maps
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- CERITA CINTA (STAGGERED SONGKET GRID) --}}
    @if($stories->isNotEmpty())
        <section class="py-16 px-4 sm:px-6 max-w-5xl mx-auto">
            <div class="text-center mb-10" data-aos="fade-up">
                <p class="text-xs uppercase tracking-[0.28em] font-bold text-[#7A1318]">Kisah Kami</p>
                <h2 class="tpl-heading text-3xl sm:text-5xl font-bold text-[#141110] mt-1">Cerita Cinta</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach($stories as $story)
                    <div class="minang-luxury-card rounded-3xl p-6 flex flex-col justify-between {{ $loop->iteration === 2 ? 'md:-translate-y-3' : '' }}" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-[#7A1318] text-[#F3D97C]">
                                    {{ $story->period ?: ($story->story_date ? \Carbon\Carbon::parse($story->story_date)->translatedFormat('F Y') : 'Momen Spesial') }}
                                </span>
                                <span class="text-lg font-bold text-[#D4AF37]">◆</span>
                            </div>
                            <h3 class="tpl-heading text-xl font-bold text-[#141110]">{{ $story->title }}</h3>
                            @if(!empty($story->description))
                                <p class="text-sm text-[#5A4B49] mt-2 leading-relaxed">{{ $story->description }}</p>
                            @endif
                        </div>
                        <div class="marawa-ribbon mt-5 rounded-full"></div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- GALERI FOTO: ASYMMETRIC LUXURY GRID + LIGHTBOX --}}
    @if($galleries->isNotEmpty())
        <section class="py-16 px-4 sm:px-6 bg-[#7A1318]/5 border-y border-[#D4AF37]/30">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-10" data-aos="fade-up">
                    <p class="text-xs uppercase tracking-[0.28em] font-bold text-[#7A1318]">Potret Bahagia</p>
                    <h2 class="tpl-heading text-3xl sm:text-5xl font-bold text-[#141110] mt-1">Galeri Momen</h2>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 auto-rows-[180px] sm:auto-rows-[220px] gap-3 sm:gap-4">
                    @foreach($galleries as $photo)
                        @php
                            $photoUrl = \App\Support\WeddingHelper::mediaUrl($photo->image_path, 'images/gallery-1.svg');
                            $spanClass = $loop->first ? 'col-span-2 row-span-2' : ($loop->iteration === 4 ? 'col-span-2' : '');
                        @endphp
                        <button type="button"
                                onclick="openGalleryLightbox({{ $loop->index }})"
                                data-lightbox-src="{{ $photoUrl }}"
                                data-lightbox-caption="{{ $photo->caption ?: 'Galeri Pernikahan' }}"
                                data-aos="zoom-in"
                                data-aos-delay="{{ $loop->index * 50 }}"
                                class="group relative rounded-2xl overflow-hidden border-2 border-[#D4AF37] shadow-md cursor-pointer {{ $spanClass }}">
                            <img src="{{ $photoUrl }}"
                                 alt="{{ $photo->caption ?: 'Galeri Pernikahan' }}"
                                 loading="lazy"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition flex items-end p-3">
                                <span class="text-xs text-[#F3D97C] font-semibold">{{ $photo->caption ?: 'Perbesar Foto' }}</span>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- AMPLOP DIGITAL (VIP BLACK-GOLD METALLIC CARD) --}}
    @if($wallets->isNotEmpty())
        <section class="py-16 px-4 sm:px-6 max-w-4xl mx-auto text-center">
            <div data-aos="fade-up">
                <p class="text-xs uppercase tracking-[0.28em] font-bold text-[#7A1318]">Tanda Kasih</p>
                <h2 class="tpl-heading text-3xl sm:text-5xl font-bold text-[#141110] mt-1 mb-2">Amplop Digital</h2>
                <p class="text-sm text-[#5A4B49] max-w-lg mx-auto mb-8">Doa restu dan kehadiran Anda merupakan karunia terindah. Bagi keluarga/sahabat yang ingin memberikan tanda kasih:</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                @foreach($wallets as $wallet)
                    <div class="rounded-3xl p-6 text-left text-[#FBF6EE] border-2 border-[#D4AF37] shadow-xl relative overflow-hidden"
                         style="background: linear-gradient(135deg, #141110 0%, #3A0A0D 100%);" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
                        <div class="flex items-center justify-between">
                            <span class="px-3.5 py-1 rounded-full text-xs font-bold bg-[#D4AF37] text-[#141110]">{{ $wallet->bank_name }}</span>
                            <span class="text-[#F3D97C] text-lg">◆</span>
                        </div>
                        <p class="text-2xl font-bold tracking-widest mt-5 text-[#F3D97C]">{{ $wallet->account_number }}</p>
                        <p class="text-xs text-[#FBF6EE]/75 mt-1">a.n. <strong class="text-[#FBF6EE]">{{ $wallet->account_name }}</strong></p>
                        <button type="button" onclick="copyWalletNumber(@json($wallet->account_number), @json($wallet->bank_name))"
                                class="mt-5 w-full py-2.5 rounded-xl text-xs font-bold bg-[#D4AF37] text-[#141110] hover:brightness-110 transition btn-shimmer cursor-pointer">
                            📋 Salin Nomor Rekening
                        </button>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- RSVP & BUKU TAMU (AJAX) --}}
    @include('templates.partials.rsvp-wishes-block')

    {{-- FOOTER MARAWA --}}
    <footer class="py-12 px-4 text-center text-[#FBF6EE] bg-[#141110] border-t-2 border-[#D4AF37]">
        <p class="tpl-heading text-3xl font-bold metallic-gold-text">{{ $groomNick }} &amp; {{ $brideNick }}</p>
        <p class="text-xs text-[#FBF6EE]/75 mt-2">Tarimo Kasih · Wassalamu'alaikum Warahmatullahi Wabarakatuh</p>
    </footer>
</main>

@include('templates.partials.invitation-core-scripts')
</body>
</html>

@php
    $defaultPrimary = '#4A2E1B';
    $defaultSecondary = '#C5A059';
    $defaultAccent = '#17332A';
    $defaultBg = '#FAF3E3';
    $defaultText = '#23170F';
    $defaultHeadingFont = 'Cormorant Garamond';
    $defaultBodyFont = 'Plus Jakarta Sans';
    $defaultCoverAsset = 'images/jawa-cover.svg';
    extract(\App\Support\WeddingHelper::prepareTemplateVars(get_defined_vars()));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    @include('templates.partials.invitation-core-head')
    <style>
        /* =========================================================
           TEMPLATE 1: ROYAL JAVANESE HERITAGE (Editorial Magazine)
           Palet: Cokelat Soga, Emas Keraton, Krem Gading, Hijau Keraton
           ========================================================= */
        .font-cinzel { font-family: 'Cinzel', Georgia, serif; }
        .font-aksara { font-family: 'Noto Sans Javanese', serif; }

        /* Tekstur Batik Kawung + Parang Halus */
        .jawa-batik-canvas {
            background-color: #FAF3E3;
            background-image:
                url("data:image/svg+xml,%3Csvg width='72' height='72' viewBox='0 0 72 72' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%23C5A059' stroke-opacity='0.14' stroke-width='1'%3E%3Ccircle cx='36' cy='36' r='14'/%3E%3Ccircle cx='0' cy='0' r='14'/%3E%3Ccircle cx='72' cy='0' r='14'/%3E%3Ccircle cx='0' cy='72' r='14'/%3E%3Ccircle cx='72' cy='72' r='14'/%3E%3Cpath d='M0,36 L36,0 L72,36 L36,72 Z' stroke-opacity='0.08'/%3E%3C/g%3E%3C/svg%3E"),
                url("data:image/svg+xml,%3Csvg width='120' height='60' viewBox='0 0 120 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M-20,60 L40,0 M20,60 L80,0 M60,60 L120,0' stroke='%234A2E1B' stroke-opacity='0.045' stroke-width='2'/%3E%3C/svg%3E");
        }

        /* Bingkai Gunungan Wayang / Pendopo Lengkung */
        .jawa-gunungan-frame {
            border-radius: 999px 999px 24px 24px;
            border: 2.5px solid #C5A059;
            padding: 8px;
            background: linear-gradient(180deg, #FFFDF9 0%, #F4E9D2 100%);
            box-shadow: 0 18px 40px rgba(74, 46, 27, 0.14);
        }

        .jawa-editorial-card {
            background: rgba(255, 253, 248, 0.94);
            border: 1px solid rgba(197, 160, 89, 0.45);
            box-shadow: 0 12px 34px rgba(74, 46, 27, 0.07);
        }

        .jawa-dropcap::first-letter {
            float: left;
            font-family: 'Cinzel', Georgia, serif;
            font-size: 3.1rem;
            line-height: 0.85;
            padding-right: 0.5rem;
            padding-top: 0.25rem;
            color: #4A2E1B;
            font-weight: 700;
        }
    </style>
</head>
<body class="tpl-body cover-lock jawa-batik-canvas" data-particle-theme="jawa">
@include('templates.partials.demo-back-button')

{{-- =========================================================
     1. OPENING COVER: TIRAI KERATON MEMBELAH KIRI-KANAN
     ========================================================= --}}
<section id="invitation-cover" data-open-effect="curtain"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-hidden">

    {{-- Panel Tirai Kiri --}}
    <div id="cover-curtain-left"
         class="absolute inset-y-0 left-0 w-1/2 border-r border-[#C5A059]/40"
         style="background: radial-gradient(circle at right center, #2B1A0E 0%, #1C1009 65%, #110905 100%);">
        <div class="w-full h-full opacity-20"
             style="background-image: url(&quot;data:image/svg+xml,%3Csvg width='56' height='56' viewBox='0 0 56 56' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='28' cy='28' r='12' fill='none' stroke='%23C5A059' stroke-width='1.2'/%3E%3Ccircle cx='0' cy='0' r='12' fill='none' stroke='%23C5A059' stroke-width='1.2'/%3E%3Ccircle cx='56' cy='0' r='12' fill='none' stroke='%23C5A059' stroke-width='1.2'/%3E%3C/svg%3E&quot;);"></div>
    </div>

    {{-- Panel Tirai Kanan --}}
    <div id="cover-curtain-right"
         class="absolute inset-y-0 right-0 w-1/2 border-l border-[#C5A059]/40"
         style="background: radial-gradient(circle at left center, #2B1A0E 0%, #1C1009 65%, #110905 100%);">
        <div class="w-full h-full opacity-20"
             style="background-image: url(&quot;data:image/svg+xml,%3Csvg width='56' height='56' viewBox='0 0 56 56' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='28' cy='28' r='12' fill='none' stroke='%23C5A059' stroke-width='1.2'/%3E%3Ccircle cx='0' cy='0' r='12' fill='none' stroke='%23C5A059' stroke-width='1.2'/%3E%3Ccircle cx='56' cy='0' r='12' fill='none' stroke='%23C5A059' stroke-width='1.2'/%3E%3C/svg%3E&quot;);"></div>
    </div>

    {{-- Kartu Sampul Gunungan Wayang --}}
    <div id="cover-inner-card"
         class="relative z-10 max-w-md w-full rounded-[34px] p-6 sm:p-9 text-center text-[#FAF3E3] border shadow-2xl my-auto backdrop-blur-md"
         style="border-color: #C5A059; background: linear-gradient(175deg, rgba(35,23,15,0.92) 0%, rgba(23,51,42,0.92) 100%); box-shadow: inset 0 0 0 6px rgba(197,160,89,0.14), 0 25px 60px rgba(0,0,0,0.65);">

        @if($isDemoMode)
            <span class="inline-block mb-3 px-3.5 py-1 rounded-full text-[10px] font-semibold tracking-[0.22em] uppercase bg-[#C5A059]/15 text-[#E4C373] border border-[#C5A059]/40">
                Mode Demo · Royal Javanese Heritage
            </span>
        @endif

        {{-- Gunungan Wayang Berdetail --}}
        <div class="w-24 mx-auto mb-2 animate-float-slow">
            <svg viewBox="0 0 180 220" class="w-full h-auto" aria-hidden="true">
                <path d="M90,8 C138,68 166,124 170,185 C140,196 115,204 90,214 C65,204 40,196 10,185 C14,124 42,68 90,8 Z"
                      fill="#23170F" fill-opacity="0.85" stroke="#C5A059" stroke-width="3"/>
                <path d="M90,28 C126,76 148,122 152,175 C128,184 109,190 90,198 C71,190 52,184 28,175 C32,122 54,76 90,28 Z"
                      fill="none" stroke="#E4C373" stroke-opacity="0.55" stroke-width="1.2"/>
                <path d="M90,34 L90,196 M58,136 Q90,104 122,136 M40,166 Q90,130 140,166"
                      fill="none" stroke="#C5A059" stroke-width="1.6"/>
                <circle cx="90" cy="92" r="14" fill="none" stroke="#C5A059" stroke-width="2"/>
                <circle cx="90" cy="92" r="5" fill="#E4C373"/>
            </svg>
        </div>

        <p class="font-aksara text-sm text-[#E4C373] tracking-wider mb-1">꧋ꦥꦮꦶꦮꦲꦤ꧀ꦲꦒꦼꦁ꧉</p>
        <p class="font-cinzel text-[11px] uppercase tracking-[0.35em] text-[#C5A059] mb-4">Pawiwahan Ageng</p>

        <div class="w-28 h-36 mx-auto mb-4 jawa-gunungan-frame overflow-hidden">
            <img src="{{ $coverImgUrl }}" alt="{{ $coupleTitle }}" class="w-full h-full object-cover rounded-t-full rounded-b-2xl">
        </div>

        <h1 class="tpl-heading text-4xl sm:text-5xl font-bold italic leading-tight text-[#FAF3E3]">
            {{ $groomNick }} <span class="not-italic text-[#C5A059]">&amp;</span> {{ $brideNick }}
        </h1>

        @if(!empty($invitation->akad_datetime))
            <p class="font-cinzel text-xs tracking-[0.22em] uppercase mt-2 text-[#FAF3E3]/80">
                {{ \Carbon\Carbon::parse($invitation->akad_datetime)->translatedFormat('d F Y') }}
            </p>
        @endif

        @if(!empty($guestNameDisplay))
            <div class="mt-5 px-4 py-3 rounded-2xl bg-black/30 border border-[#C5A059]/45">
                <p class="text-[10px] uppercase tracking-[0.2em] text-[#FAF3E3]/75">Katur Dhumateng Bapak/Ibu/Saudara/i</p>
                <p class="tpl-heading text-2xl font-semibold mt-0.5 text-[#E4C373]">{{ $guestNameDisplay }}</p>
            </div>
        @endif

        <div class="mt-6 flex flex-col sm:flex-row items-center justify-center gap-2.5">
            <button type="button" onclick="openInvitation()"
                    class="w-full sm:w-auto px-8 py-3.5 rounded-full font-semibold text-sm shadow-xl transition hover:scale-[1.03] btn-shimmer cursor-pointer"
                    style="background: linear-gradient(135deg, #C5A059, #E8CA83); color: #23170F;">
                ✉ Buka Undangan
            </button>
        </div>
    </div>
</section>

{{-- =========================================================
     2. KONTEN UTAMA (ROYAL EDITORIAL MAGAZINE LAYOUT)
     ========================================================= --}}
<main id="invitation-main" class="hidden">

    {{-- MASTHEAD EDITORIAL ROYAL MAGAZINE --}}
    <div class="border-b border-[#C5A059]/40 bg-[#23170F] text-[#FAF3E3] px-4 py-2.5 text-[10px] sm:text-xs tracking-[0.26em] uppercase">
        <div class="max-w-6xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <span class="font-cinzel text-[#E4C373]">Serat Pawiwahan · Keraton Heritage</span>
            <span class="font-aksara text-xs text-[#E4C373]">꧋ꦱꦸꦒꦼꦁꦫꦮꦸꦃ꧉</span>
            <span>{{ !empty($invitation->akad_datetime) ? \Carbon\Carbon::parse($invitation->akad_datetime)->translatedFormat('d M Y') : 'Edisi Istimewa' }}</span>
        </div>
    </div>

    {{-- HERO EDITORIAL SPLIT SPREAD --}}
    <header class="relative py-12 sm:py-20 px-4 sm:px-6 overflow-hidden"
            style="background: linear-gradient(150deg, #23170F 0%, #3E2212 52%, #17332A 100%); color: #FAF3E3;">
        <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            {{-- Kolom Editorial Tipografi (Kiri) --}}
            <div class="lg:col-span-7 text-center lg:text-left order-2 lg:order-1" data-aos="fade-right">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full border border-[#C5A059]/45 text-[11px] uppercase tracking-[0.28em] text-[#E4C373] mb-4">
                    <span>❦</span><span>The Royal Wedding Edition</span>
                </div>
                <h2 class="tpl-heading text-5xl sm:text-7xl font-bold italic leading-[1.05] text-[#FAF3E3]">
                    {{ $groomNick }}
                    <span class="block sm:inline font-cinzel not-italic text-3xl sm:text-5xl text-[#C5A059] mx-2">&amp;</span>
                    {{ $brideNick }}
                </h2>
                <p class="mt-5 text-sm sm:text-base text-[#FAF3E3]/85 max-w-xl mx-auto lg:mx-0 leading-relaxed italic">
                    "Mugi Gusti Allah tansah paring berkah lan rahmat dhumateng palakrama punika, dadosa kulawarga ingkang sakinah, mawaddah, warahmah."
                </p>

                {{-- Countdown Magazine Strip --}}
                <div class="mt-8 pt-6 border-t border-[#C5A059]/30 grid grid-cols-4 gap-2 sm:gap-4 max-w-lg mx-auto lg:mx-0">
                    @foreach([['cd-days', 'Hari'], ['cd-hours', 'Jam'], ['cd-minutes', 'Menit'], ['cd-seconds', 'Detik']] as [$id, $lbl])
                        <div class="rounded-xl py-3 px-2 bg-black/25 border border-[#C5A059]/35 text-center">
                            <div id="{{ $id }}" class="font-cinzel text-2xl sm:text-3xl font-bold text-[#E4C373]">00</div>
                            <div class="text-[10px] uppercase tracking-widest text-[#FAF3E3]/75 mt-1">{{ $lbl }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Kolom Foto Gunungan Wayang (Kanan) --}}
            <div class="lg:col-span-5 order-1 lg:order-2 flex justify-center" data-aos="fade-left">
                <div class="relative w-64 sm:w-80">
                    {{-- Latar siluet gunungan tipis --}}
                    <svg viewBox="0 0 180 220" class="absolute -inset-6 w-[calc(100%+3rem)] h-auto opacity-25 pointer-events-none animate-float-slow" aria-hidden="true">
                        <path d="M90,8 C138,68 166,124 170,185 C140,196 115,204 90,214 C65,204 40,196 10,185 C14,124 42,68 90,8 Z"
                              fill="none" stroke="#E4C373" stroke-width="2"/>
                    </svg>
                    <div class="jawa-gunungan-frame aspect-[3/4] overflow-hidden relative z-10">
                        <img src="{{ $coverImgUrl }}" alt="{{ $coupleTitle }}" class="w-full h-full object-cover rounded-t-full rounded-b-2xl">
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- EDITORIAL INTRO PARAGRAPH --}}
    <section class="py-12 px-4 sm:px-6 max-w-4xl mx-auto" data-aos="fade-up">
        <div class="jawa-editorial-card rounded-3xl p-6 sm:p-10">
            <div class="flex items-center justify-between border-b border-[#C5A059]/40 pb-3 mb-5">
                <span class="font-cinzel text-xs uppercase tracking-[0.28em] text-[#C5A059] font-bold">Assalamu'alaikum Warahmatullahi Wabarakatuh</span>
                <span class="font-aksara text-sm text-[#4A2E1B]">꧋ꦧꦔꦸꦤ꧀ꦏꦸꦭꦮꦂꦒ꧉</span>
            </div>
            <p class="jawa-dropcap text-sm sm:text-base text-[#4A2E1B]/90 leading-relaxed">
                Dengan memohon rahmat dan ridho Allah SWT serta doa restu para sesepuh dan kerabat, perkenankanlah kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri prosesi suci pernikahan putra-putri kami dalam balutan adat luhur Keraton Nusantara.
            </p>
        </div>
    </section>

    {{-- PROFIL MEMPELAI: EDITORIAL ROYAL MAGAZINE SPREAD --}}
    <section class="py-12 px-4 sm:px-6 max-w-6xl mx-auto">
        <div class="text-center mb-12" data-aos="fade-up">
            <p class="font-cinzel text-xs uppercase tracking-[0.3em] text-[#C5A059] font-semibold">Bagian I · Profil Mempelai</p>
            <h2 class="tpl-heading text-4xl sm:text-5xl font-bold italic text-[#4A2E1B] mt-1">Sang Putra &amp; Putri Pinang</h2>
        </div>

        <div class="space-y-10">
            {{-- Mempelai Pria (Spread Kiri-Kanan) --}}
            <div class="jawa-editorial-card rounded-3xl p-6 sm:p-10 grid grid-cols-1 md:grid-cols-12 gap-8 items-center" data-aos="fade-up">
                <div class="md:col-span-5 flex justify-center">
                    <div class="jawa-gunungan-frame w-52 sm:w-60 aspect-[3/4] overflow-hidden">
                        <img src="{{ $groomPhotoUrl }}" alt="{{ $invitation->groom_full_name ?? 'Mempelai Pria' }}"
                             class="w-full h-full object-cover rounded-t-full rounded-b-2xl">
                    </div>
                </div>
                <div class="md:col-span-7 text-center md:text-left space-y-3">
                    <div class="inline-block px-3 py-1 rounded-full bg-[#4A2E1B] text-[#E4C373] font-cinzel text-[10px] tracking-[0.25em] uppercase">
                        Putra Kakung · The Groom
                    </div>
                    <h3 class="tpl-heading text-3xl sm:text-4xl font-bold text-[#4A2E1B]">{{ $invitation->groom_full_name ?? $groomNick }}</h3>
                    @if(!empty($invitation->groom_nickname))
                        <p class="font-cinzel text-xs tracking-widest uppercase text-[#8A6732]">Sapaan Akrab: {{ $invitation->groom_nickname }}</p>
                    @endif
                    <div class="pt-4 border-t border-[#C5A059]/35 text-sm text-[#5A4638] space-y-1">
                        <p class="text-xs uppercase tracking-widest text-[#8A6732]">Putra Terkasih Dari</p>
                        <p>Bapak <strong class="text-[#23170F]">{{ $invitation->groom_father_name ?: '-' }}</strong></p>
                        <p>&amp; Ibu <strong class="text-[#23170F]">{{ $invitation->groom_mother_name ?: '-' }}</strong></p>
                    </div>
                </div>
            </div>

            {{-- Mempelai Wanita (Spread Kanan-Kiri / Staggered Magazine) --}}
            <div class="jawa-editorial-card rounded-3xl p-6 sm:p-10 grid grid-cols-1 md:grid-cols-12 gap-8 items-center" data-aos="fade-up">
                <div class="md:col-span-7 text-center md:text-right space-y-3 order-2 md:order-1">
                    <div class="inline-block px-3 py-1 rounded-full bg-[#17332A] text-[#E4C373] font-cinzel text-[10px] tracking-[0.25em] uppercase">
                        Putri Pinang · The Bride
                    </div>
                    <h3 class="tpl-heading text-3xl sm:text-4xl font-bold text-[#4A2E1B]">{{ $invitation->bride_full_name ?? $brideNick }}</h3>
                    @if(!empty($invitation->bride_nickname))
                        <p class="font-cinzel text-xs tracking-widest uppercase text-[#8A6732]">Sapaan Akrab: {{ $invitation->bride_nickname }}</p>
                    @endif
                    <div class="pt-4 border-t border-[#C5A059]/35 text-sm text-[#5A4638] space-y-1">
                        <p class="text-xs uppercase tracking-widest text-[#8A6732]">Putri Tercinta Dari</p>
                        <p>Bapak <strong class="text-[#23170F]">{{ $invitation->bride_father_name ?: '-' }}</strong></p>
                        <p>&amp; Ibu <strong class="text-[#23170F]">{{ $invitation->bride_mother_name ?: '-' }}</strong></p>
                    </div>
                </div>
                <div class="md:col-span-5 flex justify-center order-1 md:order-2">
                    <div class="jawa-gunungan-frame w-52 sm:w-60 aspect-[3/4] overflow-hidden">
                        <img src="{{ $bridePhotoUrl }}" alt="{{ $invitation->bride_full_name ?? 'Mempelai Wanita' }}"
                             class="w-full h-full object-cover rounded-t-full rounded-b-2xl">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- PEMBATAS GUNUNGAN EDITORIAL --}}
    <div class="flex items-center justify-center gap-4 max-w-lg mx-auto px-4 py-4" data-aos="zoom-in">
        <div class="h-px flex-1 bg-gradient-to-r from-transparent to-[#C5A059]"></div>
        <svg viewBox="0 0 60 72" class="w-9 h-auto text-[#C5A059]" aria-hidden="true">
            <path d="M30,4 C46,24 55,44 56,64 C44,68 30,70 30,70 C30,70 16,68 4,64 C5,44 14,24 30,4 Z" fill="none" stroke="currentColor" stroke-width="2.2"/>
            <line x1="30" y1="14" x2="30" y2="66" stroke="currentColor" stroke-width="1.5"/>
        </svg>
        <div class="h-px flex-1 bg-gradient-to-l from-transparent to-[#C5A059]"></div>
    </div>

    {{-- RANGKAIAN ACARA + EMBED GOOGLE MAPS --}}
    <section class="py-12 px-4 sm:px-6 max-w-5xl mx-auto">
        <div class="text-center mb-10" data-aos="fade-up">
            <p class="font-cinzel text-xs uppercase tracking-[0.3em] text-[#C5A059] font-semibold">Bagian II · Jadwal Prosesi</p>
            <h2 class="tpl-heading text-4xl sm:text-5xl font-bold italic text-[#4A2E1B] mt-1">Akad Nikah &amp; Panggih / Resepsi</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Akad Nikah --}}
            <div class="jawa-editorial-card rounded-3xl p-7 flex flex-col justify-between" data-aos="fade-up" data-aos-delay="50">
                <div class="text-center">
                    <span class="inline-block px-4 py-1 rounded-full font-cinzel text-[11px] font-bold tracking-widest uppercase bg-[#17332A] text-[#E4C373] mb-4">Akad Nikah</span>
                    @if(!empty($invitation->akad_datetime))
                        @php $akad = \Carbon\Carbon::parse($invitation->akad_datetime); @endphp
                        <p class="tpl-heading text-3xl font-bold text-[#4A2E1B]">{{ $akad->translatedFormat('l, d F Y') }}</p>
                        <p class="text-sm font-semibold mt-1 text-[#8A6732]">Pukul {{ $akad->format('H:i') }} WIB - Selesai</p>
                    @else
                        <p class="text-sm text-[#5A4638]">Jadwal akan diinformasikan</p>
                    @endif
                    <p class="text-sm text-[#5A4638] mt-3 leading-relaxed">{{ $invitation->akad_address ?: 'Lokasi Akad Nikah' }}</p>
                </div>

                @if(!empty($akadMapsEmbedUrl))
                    <div class="mt-5 rounded-2xl overflow-hidden border border-[#C5A059]/40 h-44 bg-[#EDE3D2]">
                        <iframe src="{{ $akadMapsEmbedUrl }}" class="w-full h-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Peta Akad Nikah"></iframe>
                    </div>
                @endif

                @if(!empty($invitation->akad_maps_url))
                    <div class="mt-4 text-center">
                        <button type="button"
                                data-maps-url="{{ $invitation->akad_maps_url }}"
                                data-maps-title="{{ $invitation->akad_address ?: 'Lokasi Akad Nikah' }}"
                                onclick="openMapsModal(this.dataset.mapsUrl, this.dataset.mapsTitle)"
                                class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full text-xs font-semibold tpl-btn-primary btn-shimmer cursor-pointer">
                            📍 Perbesar Peta Lokasi
                        </button>
                    </div>
                @endif
            </div>

            {{-- Resepsi --}}
            <div class="jawa-editorial-card rounded-3xl p-7 flex flex-col justify-between" data-aos="fade-up" data-aos-delay="120">
                <div class="text-center">
                    <span class="inline-block px-4 py-1 rounded-full font-cinzel text-[11px] font-bold tracking-widest uppercase bg-[#4A2E1B] text-[#E4C373] mb-4">Panggih &amp; Resepsi</span>
                    @if(!empty($invitation->reception_datetime))
                        @php $resepsi = \Carbon\Carbon::parse($invitation->reception_datetime); @endphp
                        <p class="tpl-heading text-3xl font-bold text-[#4A2E1B]">{{ $resepsi->translatedFormat('l, d F Y') }}</p>
                        <p class="text-sm font-semibold mt-1 text-[#8A6732]">Pukul {{ $resepsi->format('H:i') }} WIB - Selesai</p>
                    @else
                        <p class="text-sm text-[#5A4638]">Jadwal akan diinformasikan</p>
                    @endif
                    <p class="text-sm text-[#5A4638] mt-3 leading-relaxed">{{ $invitation->reception_address ?: 'Lokasi Resepsi' }}</p>
                </div>

                @if(!empty($receptionMapsEmbedUrl))
                    <div class="mt-5 rounded-2xl overflow-hidden border border-[#C5A059]/40 h-44 bg-[#EDE3D2]">
                        <iframe src="{{ $receptionMapsEmbedUrl }}" class="w-full h-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Peta Resepsi"></iframe>
                    </div>
                @endif

                @if(!empty($invitation->reception_maps_url))
                    <div class="mt-4 text-center">
                        <button type="button"
                                data-maps-url="{{ $invitation->reception_maps_url }}"
                                data-maps-title="{{ $invitation->reception_address ?: 'Lokasi Resepsi' }}"
                                onclick="openMapsModal(this.dataset.mapsUrl, this.dataset.mapsTitle)"
                                class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full text-xs font-semibold tpl-btn-primary btn-shimmer cursor-pointer">
                            📍 Perbesar Peta Lokasi
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- CERITA CINTA (EDITORIAL CHAPTERS) --}}
    @if($stories->isNotEmpty())
        <section class="py-14 px-4 sm:px-6" style="background: linear-gradient(180deg, rgba(74,46,27,0.06) 0%, rgba(23,51,42,0.05) 100%);">
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-10" data-aos="fade-up">
                    <p class="font-cinzel text-xs uppercase tracking-[0.3em] text-[#C5A059] font-semibold">Bagian III · Jejak Langkah</p>
                    <h2 class="tpl-heading text-4xl sm:text-5xl font-bold italic text-[#4A2E1B] mt-1">Kisah Kasih</h2>
                </div>
                <div class="space-y-5">
                    @foreach($stories as $story)
                        <article class="jawa-editorial-card rounded-2xl p-6 sm:p-7 flex flex-col sm:flex-row items-start gap-5" data-aos="fade-up" data-aos-delay="{{ $loop->index * 70 }}">
                            <div class="sm:w-36 shrink-0 border-b sm:border-b-0 sm:border-r border-[#C5A059]/40 pb-3 sm:pb-0 sm:pr-4 w-full">
                                <span class="font-cinzel text-xs text-[#C5A059] font-bold">BAB {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <p class="text-xs font-semibold text-[#4A2E1B] mt-1">
                                    {{ $story->period ?: ($story->story_date ? \Carbon\Carbon::parse($story->story_date)->translatedFormat('F Y') : 'Kisah Kami') }}
                                </p>
                            </div>
                            <div class="flex-1">
                                <h3 class="tpl-heading text-2xl font-bold text-[#4A2E1B]">{{ $story->title }}</h3>
                                @if(!empty($story->description))
                                    <p class="text-sm text-[#5A4638] mt-1.5 leading-relaxed">{{ $story->description }}</p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- GALERI FOTO (EDITORIAL SPREAD + LIGHTBOX) --}}
    @if($galleries->isNotEmpty())
        <section class="py-16 px-4 sm:px-6 max-w-6xl mx-auto">
            <div class="text-center mb-10" data-aos="fade-up">
                <p class="font-cinzel text-xs uppercase tracking-[0.3em] text-[#C5A059] font-semibold">Bagian IV · Dokumentasi</p>
                <h2 class="tpl-heading text-4xl sm:text-5xl font-bold italic text-[#4A2E1B] mt-1">Galeri Foto</h2>
                <p class="text-xs text-[#5A4638] mt-1">Sentuh foto untuk melihat pratinjau ukuran penuh</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-5">
                @foreach($galleries as $photo)
                    @php $photoUrl = \App\Support\WeddingHelper::mediaUrl($photo->image_path, 'images/gallery-2.svg'); @endphp
                    <button type="button"
                            onclick="openGalleryLightbox({{ $loop->index }})"
                            data-lightbox-src="{{ $photoUrl }}"
                            data-lightbox-caption="{{ $photo->caption ?: 'Dokumentasi Pernikahan' }}"
                            data-aos="zoom-in-up"
                            data-aos-delay="{{ $loop->index * 50 }}"
                            class="jawa-editorial-card rounded-2xl overflow-hidden group text-left cursor-pointer {{ $loop->first ? 'col-span-2 md:col-span-2 md:row-span-2' : '' }}">
                        <div class="{{ $loop->first ? 'aspect-[4/3] md:h-full' : 'aspect-[4/5]' }} overflow-hidden relative">
                            <img src="{{ $photoUrl }}"
                                 alt="{{ $photo->caption ?: 'Galeri Pernikahan' }}"
                                 loading="lazy"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#23170F]/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition flex items-end p-3">
                                <span class="text-xs text-[#FAF3E3] font-medium">{{ $photo->caption ?: 'Lihat Foto' }}</span>
                            </div>
                        </div>
                    </button>
                @endforeach
            </div>
        </section>
    @endif

    {{-- AMPLOP DIGITAL (TALI ASIH KERATON) --}}
    @if($wallets->isNotEmpty())
        <section class="py-16 px-4 sm:px-6" style="background: linear-gradient(180deg, rgba(23,51,42,0.06) 0%, rgba(197,160,89,0.08) 100%);">
            <div class="max-w-4xl mx-auto text-center">
                <div data-aos="fade-up">
                    <p class="font-cinzel text-xs uppercase tracking-[0.3em] text-[#C5A059] font-semibold">Bagian V · Tali Asih</p>
                    <h2 class="tpl-heading text-4xl sm:text-5xl font-bold italic text-[#4A2E1B] mt-1 mb-2">Amplop Digital</h2>
                    <p class="text-sm text-[#5A4638] max-w-lg mx-auto mb-8">Doa restu Bapak/Ibu/Saudara/i adalah hadiah terindah. Namun bagi yang berkeinginan memberikan tanda kasih:</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    @foreach($wallets as $wallet)
                        <div class="jawa-editorial-card rounded-2xl p-6 text-left relative overflow-hidden" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
                            <div class="flex items-center justify-between">
                                <span class="px-3.5 py-1 rounded-full text-xs font-bold bg-[#17332A] text-[#E4C373]">{{ $wallet->bank_name }}</span>
                                <span class="font-aksara text-base text-[#C5A059]">꧋ꦱ꧉</span>
                            </div>
                            <p class="font-cinzel text-xl font-bold tracking-wider mt-4 text-[#23170F]">{{ $wallet->account_number }}</p>
                            <p class="text-xs text-[#5A4638] mt-1">a.n. <strong class="text-[#23170F]">{{ $wallet->account_name }}</strong></p>
                            <button type="button" onclick="copyWalletNumber(@json($wallet->account_number), @json($wallet->bank_name))"
                                    class="mt-4 w-full py-2.5 rounded-xl text-xs font-semibold border border-[#4A2E1B] text-[#4A2E1B] bg-[#FAF3E3] hover:bg-[#4A2E1B] hover:text-[#FAF3E3] transition cursor-pointer">
                                📋 Salin Nomor Rekening
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- RSVP & BUKU TAMU (AJAX) --}}
    @include('templates.partials.rsvp-wishes-block')

    {{-- FOOTER KERATON --}}
    <footer class="py-12 px-4 text-center text-[#FAF3E3] border-t border-[#C5A059]/40"
            style="background: linear-gradient(180deg, #23170F 0%, #17332A 100%);">
        <p class="font-aksara text-lg text-[#E4C373] mb-1">꧋ꦩꦠꦸꦂꦤꦸꦮꦸꦤ꧀꧉</p>
        <p class="tpl-heading text-3xl font-bold italic text-[#E4C373]">{{ $groomNick }} &amp; {{ $brideNick }}</p>
        <p class="text-xs text-[#FAF3E3]/75 mt-2">Merupakan suatu kehormatan dan kebahagiaan bagi kami atas kehadiran dan doa restu Anda.</p>
    </footer>
</main>

@include('templates.partials.invitation-core-scripts')
</body>
</html>

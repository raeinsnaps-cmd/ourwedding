@php
    $defaultPrimary = '#9E3B2B';
    $defaultSecondary = '#C8A46B';
    $defaultAccent = '#171717';
    $defaultBg = '#F9F7F3';
    $defaultText = '#171717';
    $defaultHeadingFont = 'Bodoni Moda';
    $defaultBodyFont = 'Plus Jakarta Sans';
    $defaultCoverAsset = 'images/batak-cover.svg';
    extract(\App\Support\WeddingHelper::prepareTemplateVars(get_defined_vars()));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    @include('templates.partials.invitation-core-head')
    <style>
        /* =========================================================
           TEMPLATE 3: MODERN ULOS & ELEGANCE (Clean Modern Storytelling)
           Palet: Putih Gading, Merah Bata Terracotta, Hitam, Perak/Emas
           ========================================================= */
        .font-space { font-family: 'Space Grotesk', system-ui, sans-serif; }

        /* Aksen Pola Tenun Ulos Ragi Hotang Minimalis */
        .ulos-weave-band {
            background-image: repeating-linear-gradient(
                90deg,
                #171717 0px, #171717 12px,
                #9E3B2B 12px, #9E3B2B 20px,
                #F9F7F3 20px, #F9F7F3 23px,
                #C8A46B 23px, #C8A46B 27px,
                #171717 27px, #171717 32px
            );
        }

        .ulos-vertical-rail {
            background-image: repeating-linear-gradient(
                180deg,
                #171717 0px, #171717 16px,
                #9E3B2B 16px, #9E3B2B 24px,
                #C8A46B 24px, #C8A46B 28px,
                #E8E3D9 28px, #E8E3D9 32px
            );
        }

        .batak-modern-card {
            background: #FFFFFF;
            border: 1px solid #E2DDD3;
            box-shadow: 0 10px 30px rgba(23, 23, 23, 0.04);
        }

        .ulos-photo-border {
            position: relative;
            padding: 10px;
            background: #FFFFFF;
            border: 1.5px solid #171717;
        }
        .ulos-photo-border::before {
            content: "";
            position: absolute;
            top: 10px;
            bottom: 10px;
            left: -6px;
            width: 6px;
            background-image: repeating-linear-gradient(180deg, #9E3B2B 0 10px, #171717 10px 18px, #C8A46B 18px 22px);
        }
        .ulos-photo-border::after {
            content: "";
            position: absolute;
            top: 10px;
            bottom: 10px;
            right: -6px;
            width: 6px;
            background-image: repeating-linear-gradient(180deg, #9E3B2B 0 10px, #171717 10px 18px, #C8A46B 18px 22px);
        }
    </style>
</head>
<body class="tpl-body cover-lock bg-[#F9F7F3] text-[#171717]" data-particle-theme="batak">
@include('templates.partials.demo-back-button')

{{-- =========================================================
     1. OPENING COVER: ARCHITECTURAL SLIDE-UP LIFT
     ========================================================= --}}
<section id="invitation-cover" data-open-effect="lift"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#F9F7F3] overflow-y-auto">
    {{-- Pita Tenun Ulos Sisi Kiri & Kanan --}}
    <div class="hidden sm:block fixed inset-y-0 left-0 w-3 ulos-vertical-rail"></div>
    <div class="hidden sm:block fixed inset-y-0 right-0 w-3 ulos-vertical-rail"></div>

    <div class="relative max-w-lg w-full bg-white border border-[#171717] p-6 sm:p-10 text-center shadow-2xl my-auto">
        <div class="h-1.5 w-full ulos-weave-band mb-6"></div>

        @if($isDemoMode)
            <span class="inline-block mb-3 px-3 py-1 text-[10px] font-space uppercase tracking-[0.25em] bg-[#171717] text-[#F9F7F3]">
                Mode Demo · Modern Ulos &amp; Elegance
            </span>
        @endif

        {{-- Ornamen Gorga Batak Minimalis --}}
        <div class="w-24 mx-auto mb-3 animate-float-slow text-[#9E3B2B]">
            <svg viewBox="0 0 120 46" class="w-full h-auto" aria-hidden="true">
                <path d="M8,23 Q34,2 60,23 Q86,2 112,23 Q86,44 60,23 Q34,44 8,23 Z" fill="none" stroke="currentColor" stroke-width="2.2"/>
                <circle cx="60" cy="23" r="5" fill="#C8A46B" stroke="#171717" stroke-width="1.5"/>
            </svg>
        </div>

        <p class="font-space text-[11px] uppercase tracking-[0.34em] text-[#9E3B2B] font-semibold mb-4">Horas · Undangan Pernikahan</p>

        <div class="w-36 h-44 mx-auto mb-5 ulos-photo-border">
            <img src="{{ $coverImgUrl }}" alt="{{ $coupleTitle }}" class="w-full h-full object-cover">
        </div>

        <h1 class="tpl-heading text-4xl sm:text-5xl font-bold tracking-tight text-[#171717]">
            {{ $groomNick }} <span class="italic font-normal text-[#9E3B2B]">&amp;</span> {{ $brideNick }}
        </h1>

        @if(!empty($invitation->akad_datetime))
            <p class="font-space text-xs tracking-[0.28em] uppercase mt-2 text-[#555555]">
                {{ \Carbon\Carbon::parse($invitation->akad_datetime)->translatedFormat('d · m · Y') }}
            </p>
        @endif

        @if(!empty($guestNameDisplay))
            <div class="mt-5 px-4 py-3 border border-[#171717]/20 bg-[#F9F7F3]">
                <p class="font-space text-[10px] uppercase tracking-[0.22em] text-[#666666]">Kepada Yth. Bapak/Ibu/Saudara/i</p>
                <p class="tpl-heading text-xl font-bold mt-0.5 text-[#9E3B2B]">{{ $guestNameDisplay }}</p>
            </div>
        @endif

        <div class="mt-6">
            <button type="button" onclick="openInvitation()"
                    class="w-full sm:w-auto px-8 py-3.5 bg-[#171717] hover:bg-[#9E3B2B] text-[#F9F7F3] font-space text-xs uppercase tracking-[0.22em] font-semibold transition-colors duration-300 btn-shimmer cursor-pointer">
                Buka Undangan →
            </button>
        </div>

        <div class="h-1.5 w-full ulos-weave-band mt-7"></div>
    </div>
</section>

{{-- =========================================================
     2. KONTEN UTAMA (CLEAN MODERN STORYTELLING)
     ========================================================= --}}
<main id="invitation-main" class="hidden relative">
    {{-- Story Progress Bar di Atas --}}
    <div class="fixed top-0 left-0 right-0 h-1 bg-[#E2DDD3] z-40">
        <div id="storyScrollProgress" class="h-full bg-[#9E3B2B] w-0 transition-all duration-150"></div>
    </div>

    {{-- HERO CLEAN MODERN STORYTELLING --}}
    <header class="relative bg-[#171717] text-[#F9F7F3] overflow-hidden">
        <div class="h-2 w-full ulos-weave-band"></div>
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-16 sm:py-24 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6 space-y-5" data-aos="fade-right">
                <div class="inline-flex items-center gap-3 font-space text-xs uppercase tracking-[0.3em] text-[#C8A46B]">
                    <span class="w-8 h-px bg-[#C8A46B]"></span>
                    <span>Sacred Union · Nusantara Modern</span>
                </div>
                <h2 class="tpl-heading text-5xl sm:text-7xl font-bold leading-[1.03] text-[#F9F7F3]">
                    {{ $groomNick }}
                    <span class="block text-[#9E3B2B] italic font-normal text-4xl sm:text-5xl my-1">&amp;</span>
                    {{ $brideNick }}
                </h2>
                <p class="text-sm sm:text-base text-[#D6D3CD] max-w-lg leading-relaxed">
                    "Mardalan ma hita rap dohot holong, sada roha, sada panghirimon di bagasan pasu-pasu ni Tuhan." — Berjalan bersama dalam kasih, satu hati, dan satu pengharapan suci.
                </p>

                {{-- Minimalist Hairline Countdown --}}
                <div class="pt-6 border-t border-white/15 grid grid-cols-4 gap-3 max-w-md">
                    @foreach([['cd-days', 'Hari'], ['cd-hours', 'Jam'], ['cd-minutes', 'Menit'], ['cd-seconds', 'Detik']] as [$id, $lbl])
                        <div class="border-l border-[#C8A46B]/50 pl-3">
                            <div id="{{ $id }}" class="font-space text-2xl sm:text-3xl font-bold text-[#F9F7F3]">00</div>
                            <div class="font-space text-[10px] uppercase tracking-widest text-[#C8A46B] mt-0.5">{{ $lbl }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-6 flex justify-center lg:justify-end" data-aos="fade-left">
                <div class="relative w-72 sm:w-96">
                    <div class="ulos-photo-border aspect-[4/5] shadow-2xl">
                        <img src="{{ $coverImgUrl }}" alt="{{ $coupleTitle }}" class="w-full h-full object-cover">
                    </div>
                    <div class="mt-3 flex items-center justify-between font-space text-[11px] uppercase tracking-[0.2em] text-[#C8A46B]">
                        <span>{{ $coupleTitle }}</span>
                        <span>{{ !empty($invitation->akad_datetime) ? \Carbon\Carbon::parse($invitation->akad_datetime)->format('Y') : date('Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- 01 / PROFIL MEMPELAI (CLEAN DIPTYCH STORYTELLING) --}}
    <section class="py-16 sm:py-20 px-4 sm:px-6 max-w-6xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-end justify-between border-b border-[#171717]/15 pb-6 mb-12 gap-4" data-aos="fade-up">
            <div>
                <span class="font-space text-xs font-bold tracking-[0.25em] text-[#9E3B2B]">01 / MEMPELAI</span>
                <h2 class="tpl-heading text-3xl sm:text-5xl font-bold text-[#171717] mt-1">Dua Jiwa Satu Tujuan</h2>
            </div>
            <p class="text-sm text-[#555555] max-w-md">
                Dengan memohon berkat dan penyertaan Tuhan Yang Maha Esa, kami mengundang Bapak/Ibu/Saudara/i pada hari bahagia kami:
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12">
            {{-- Mempelai Pria --}}
            <article class="batak-modern-card p-6 sm:p-8 flex flex-col items-center text-center" data-aos="fade-up" data-aos-delay="50">
                <div class="ulos-photo-border w-48 h-60 mb-6">
                    <img src="{{ $groomPhotoUrl }}" alt="{{ $invitation->groom_full_name ?? 'Mempelai Pria' }}"
                         class="w-full h-full object-cover grayscale-[20%] hover:grayscale-0 transition duration-500">
                </div>
                <span class="font-space text-[10px] uppercase tracking-[0.28em] px-3 py-1 bg-[#171717] text-[#F9F7F3] mb-3">Mempelai Pria</span>
                <h3 class="tpl-heading text-3xl font-bold text-[#171717]">{{ $invitation->groom_full_name ?? $groomNick }}</h3>
                @if(!empty($invitation->groom_nickname))
                    <p class="font-space text-xs text-[#9E3B2B] mt-1 tracking-wider uppercase">{{ $invitation->groom_nickname }}</p>
                @endif
                <div class="mt-5 pt-4 border-t border-[#E2DDD3] w-full text-sm text-[#555555]">
                    <p>Putra dari Bapak <strong class="text-[#171717]">{{ $invitation->groom_father_name ?: '-' }}</strong></p>
                    <p>&amp; Ibu <strong class="text-[#171717]">{{ $invitation->groom_mother_name ?: '-' }}</strong></p>
                </div>
            </article>

            {{-- Mempelai Wanita --}}
            <article class="batak-modern-card p-6 sm:p-8 flex flex-col items-center text-center" data-aos="fade-up" data-aos-delay="120">
                <div class="ulos-photo-border w-48 h-60 mb-6">
                    <img src="{{ $bridePhotoUrl }}" alt="{{ $invitation->bride_full_name ?? 'Mempelai Wanita' }}"
                         class="w-full h-full object-cover grayscale-[20%] hover:grayscale-0 transition duration-500">
                </div>
                <span class="font-space text-[10px] uppercase tracking-[0.28em] px-3 py-1 bg-[#9E3B2B] text-[#F9F7F3] mb-3">Mempelai Wanita</span>
                <h3 class="tpl-heading text-3xl font-bold text-[#171717]">{{ $invitation->bride_full_name ?? $brideNick }}</h3>
                @if(!empty($invitation->bride_nickname))
                    <p class="font-space text-xs text-[#9E3B2B] mt-1 tracking-wider uppercase">{{ $invitation->bride_nickname }}</p>
                @endif
                <div class="mt-5 pt-4 border-t border-[#E2DDD3] w-full text-sm text-[#555555]">
                    <p>Putri dari Bapak <strong class="text-[#171717]">{{ $invitation->bride_father_name ?: '-' }}</strong></p>
                    <p>&amp; Ibu <strong class="text-[#171717]">{{ $invitation->bride_mother_name ?: '-' }}</strong></p>
                </div>
            </article>
        </div>
    </section>

    {{-- PEMBATAS TENUN ULOS --}}
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="h-2 w-full ulos-weave-band"></div>
    </div>

    {{-- 02 / RANGKAIAN ACARA + EMBED GOOGLE MAPS --}}
    <section class="py-16 sm:py-20 px-4 sm:px-6 max-w-6xl mx-auto">
        <div class="mb-12" data-aos="fade-up">
            <span class="font-space text-xs font-bold tracking-[0.25em] text-[#9E3B2B]">02 / RANGKAIAN ACARA</span>
            <h2 class="tpl-heading text-3xl sm:text-5xl font-bold text-[#171717] mt-1">Pemberkatan / Akad &amp; Resepsi Adat</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Akad / Pemberkatan --}}
            <div class="bg-[#171717] text-[#F9F7F3] p-7 sm:p-8 flex flex-col justify-between border-t-4 border-[#9E3B2B]" data-aos="fade-up" data-aos-delay="50">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="font-space text-xs uppercase tracking-[0.24em] text-[#C8A46B]">Sesi Pertama</span>
                        <span class="font-space text-xs px-2.5 py-1 bg-[#9E3B2B] text-white">Akad / Pemberkatan</span>
                    </div>
                    @if(!empty($invitation->akad_datetime))
                        @php $akad = \Carbon\Carbon::parse($invitation->akad_datetime); @endphp
                        <p class="tpl-heading text-3xl font-bold text-[#F9F7F3]">{{ $akad->translatedFormat('l, d F Y') }}</p>
                        <p class="font-space text-sm text-[#C8A46B] mt-1">Pukul {{ $akad->format('H:i') }} WIB — Selesai</p>
                    @else
                        <p class="text-sm text-[#D6D3CD]">Jadwal akan diinformasikan</p>
                    @endif
                    <p class="text-sm text-[#D6D3CD] mt-4 leading-relaxed">{{ $invitation->akad_address ?: 'Lokasi Acara Pertama' }}</p>
                </div>

                @if(!empty($akadMapsEmbedUrl))
                    <div class="mt-5 overflow-hidden border border-white/15 h-44 bg-black">
                        <iframe src="{{ $akadMapsEmbedUrl }}" class="w-full h-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Peta Lokasi Pertama"></iframe>
                    </div>
                @endif

                @if(!empty($invitation->akad_maps_url))
                    <div class="mt-5">
                        <button type="button"
                                data-maps-url="{{ $invitation->akad_maps_url }}"
                                data-maps-title="{{ $invitation->akad_address ?: 'Lokasi Acara' }}"
                                onclick="openMapsModal(this.dataset.mapsUrl, this.dataset.mapsTitle)"
                                class="w-full py-3 bg-[#9E3B2B] hover:bg-[#b54533] text-white font-space text-xs uppercase tracking-[0.2em] font-semibold transition cursor-pointer btn-shimmer">
                            📍 Buka Peta Lokasi
                        </button>
                    </div>
                @endif
            </div>

            {{-- Resepsi / Unjuk Adat --}}
            <div class="batak-modern-card p-7 sm:p-8 flex flex-col justify-between border-t-4 border-[#171717]" data-aos="fade-up" data-aos-delay="120">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="font-space text-xs uppercase tracking-[0.24em] text-[#9E3B2B]">Sesi Kedua</span>
                        <span class="font-space text-xs px-2.5 py-1 bg-[#171717] text-[#F9F7F3]">Resepsi Adat</span>
                    </div>
                    @if(!empty($invitation->reception_datetime))
                        @php $resepsi = \Carbon\Carbon::parse($invitation->reception_datetime); @endphp
                        <p class="tpl-heading text-3xl font-bold text-[#171717]">{{ $resepsi->translatedFormat('l, d F Y') }}</p>
                        <p class="font-space text-sm text-[#9E3B2B] mt-1">Pukul {{ $resepsi->format('H:i') }} WIB — Selesai</p>
                    @else
                        <p class="text-sm text-[#555555]">Jadwal akan diinformasikan</p>
                    @endif
                    <p class="text-sm text-[#555555] mt-4 leading-relaxed">{{ $invitation->reception_address ?: 'Lokasi Resepsi' }}</p>
                </div>

                @if(!empty($receptionMapsEmbedUrl))
                    <div class="mt-5 overflow-hidden border border-[#E2DDD3] h-44 bg-[#EDE8DF]">
                        <iframe src="{{ $receptionMapsEmbedUrl }}" class="w-full h-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Peta Resepsi"></iframe>
                    </div>
                @endif

                @if(!empty($invitation->reception_maps_url))
                    <div class="mt-5">
                        <button type="button"
                                data-maps-url="{{ $invitation->reception_maps_url }}"
                                data-maps-title="{{ $invitation->reception_address ?: 'Lokasi Resepsi' }}"
                                onclick="openMapsModal(this.dataset.mapsUrl, this.dataset.mapsTitle)"
                                class="w-full py-3 bg-[#171717] hover:bg-[#9E3B2B] text-[#F9F7F3] font-space text-xs uppercase tracking-[0.2em] font-semibold transition cursor-pointer btn-shimmer">
                            📍 Buka Peta Lokasi
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- 03 / KISAH CINTA (CLEAN STORYTELLING TIMELINE) --}}
    @if($stories->isNotEmpty())
        <section class="py-16 px-4 sm:px-6 bg-[#171717] text-[#F9F7F3]">
            <div class="max-w-4xl mx-auto">
                <div class="mb-12" data-aos="fade-up">
                    <span class="font-space text-xs font-bold tracking-[0.25em] text-[#C8A46B]">03 / KISAH PERJALANAN</span>
                    <h2 class="tpl-heading text-3xl sm:text-5xl font-bold mt-1">Cerita Cinta Kami</h2>
                </div>

                <div class="space-y-8 border-l-2 border-[#9E3B2B] pl-6 sm:pl-10">
                    @foreach($stories as $story)
                        <div class="relative" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
                            <span class="absolute -left-[31px] sm:-left-[47px] top-1.5 w-3.5 h-3.5 bg-[#C8A46B] border-2 border-[#171717]"></span>
                            <span class="font-space text-xs uppercase tracking-[0.25em] text-[#C8A46B]">
                                {{ $story->period ?: ($story->story_date ? \Carbon\Carbon::parse($story->story_date)->translatedFormat('F Y') : 'Chapter ' . $loop->iteration) }}
                            </span>
                            <h3 class="tpl-heading text-2xl sm:text-3xl font-bold text-[#F9F7F3] mt-1">{{ $story->title }}</h3>
                            @if(!empty($story->description))
                                <p class="text-sm text-[#D6D3CD] mt-2 leading-relaxed max-w-2xl">{{ $story->description }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 04 / GALERI FOTO (MODERN EDITORIAL FILMSTRIP + LIGHTBOX) --}}
    @if($galleries->isNotEmpty())
        <section class="py-16 sm:py-20 px-4 sm:px-6 max-w-6xl mx-auto">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10 gap-3" data-aos="fade-up">
                <div>
                    <span class="font-space text-xs font-bold tracking-[0.25em] text-[#9E3B2B]">04 / GALERI MOMEN</span>
                    <h2 class="tpl-heading text-3xl sm:text-5xl font-bold text-[#171717] mt-1">Potret Kebahagiaan</h2>
                </div>
                <p class="font-space text-xs uppercase tracking-widest text-[#666666]">Klik foto untuk Lightbox</p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($galleries as $photo)
                    @php $photoUrl = \App\Support\WeddingHelper::mediaUrl($photo->image_path, 'images/gallery-3.svg'); @endphp
                    <button type="button"
                            onclick="openGalleryLightbox({{ $loop->index }})"
                            data-lightbox-src="{{ $photoUrl }}"
                            data-lightbox-caption="{{ $photo->caption ?: 'Potret Kebahagiaan' }}"
                            data-aos="fade-up"
                            data-aos-delay="{{ $loop->index * 50 }}"
                            class="batak-modern-card p-2 group text-left cursor-pointer">
                        <div class="aspect-[4/5] overflow-hidden bg-[#ECE7DE]">
                            <img src="{{ $photoUrl }}"
                                 alt="{{ $photo->caption ?: 'Galeri Pernikahan' }}"
                                 loading="lazy"
                                 class="w-full h-full object-cover grayscale-[35%] group-hover:grayscale-0 group-hover:scale-105 transition duration-500">
                        </div>
                        @if(!empty($photo->caption))
                            <p class="pt-2 px-1 font-space text-[11px] uppercase tracking-wider text-[#555555] truncate">{{ $photo->caption }}</p>
                        @endif
                    </button>
                @endforeach
            </div>
        </section>
    @endif

    {{-- 05 / AMPLOP DIGITAL --}}
    @if($wallets->isNotEmpty())
        <section class="py-16 px-4 sm:px-6 bg-[#EFECE5] border-y border-[#E2DDD3]">
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-10" data-aos="fade-up">
                    <span class="font-space text-xs font-bold tracking-[0.25em] text-[#9E3B2B]">05 / TANDA KASIH</span>
                    <h2 class="tpl-heading text-3xl sm:text-5xl font-bold text-[#171717] mt-1 mb-2">Amplop Digital</h2>
                    <p class="text-sm text-[#555555] max-w-lg mx-auto">Doa restu dan kehadiran Anda adalah sukacita terbesar bagi kami. Bagi yang ingin mengirimkan tanda kasih:</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    @foreach($wallets as $wallet)
                        <div class="batak-modern-card p-6 border-l-4 border-l-[#9E3B2B]" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
                            <div class="flex items-center justify-between">
                                <span class="font-space text-xs font-bold uppercase tracking-wider px-3 py-1 bg-[#171717] text-[#F9F7F3]">{{ $wallet->bank_name }}</span>
                                <span class="text-[#C8A46B] font-bold">✦</span>
                            </div>
                            <p class="font-space text-2xl font-bold tracking-wider mt-4 text-[#171717]">{{ $wallet->account_number }}</p>
                            <p class="text-xs text-[#555555] mt-1">a.n. <strong class="text-[#171717]">{{ $wallet->account_name }}</strong></p>
                            <button type="button" onclick="copyWalletNumber(@json($wallet->account_number), @json($wallet->bank_name))"
                                    class="mt-4 w-full py-2.5 bg-[#9E3B2B] hover:bg-[#171717] text-white font-space text-xs uppercase tracking-widest font-semibold transition cursor-pointer">
                                📋 Salin Nomor Rekening
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 06 / RSVP & BUKU TAMU (AJAX) --}}
    @include('templates.partials.rsvp-wishes-block')

    {{-- FOOTER ULOS --}}
    <footer class="bg-[#171717] text-[#F9F7F3] text-center">
        <div class="py-12 px-4">
            <p class="font-space text-xs uppercase tracking-[0.35em] text-[#C8A46B] mb-2">Mauliate Godang · Terima Kasih</p>
            <p class="tpl-heading text-4xl font-bold">{{ $groomNick }} <span class="text-[#9E3B2B] italic">&amp;</span> {{ $brideNick }}</p>
        </div>
        <div class="h-2 w-full ulos-weave-band"></div>
    </footer>
</main>

@include('templates.partials.invitation-core-scripts')
<script>
    window.addEventListener('scroll', function () {
        const bar = document.getElementById('storyScrollProgress');
        if (!bar) return;
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
        if (docHeight <= 0) return;
        const pct = Math.min(100, Math.max(0, (window.scrollY / docHeight) * 100));
        bar.style.width = pct + '%';
    }, { passive: true });
</script>
</body>
</html>

{{-- Particle Overlay Layer --}}
<div id="luxury-particles-layer" aria-hidden="true"></div>

{{-- Gallery Lightbox Preview Modal --}}
<div id="galleryLightbox"
     class="fixed inset-0 z-[80] hidden items-center justify-center p-4 bg-black/90 backdrop-blur-md opacity-0 transition-opacity duration-300"
     onclick="if(event.target === this) closeGalleryLightbox()">
    <button type="button" onclick="closeGalleryLightbox()"
            class="absolute top-4 right-4 w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 text-white text-xl flex items-center justify-center cursor-pointer"
            aria-label="Tutup galeri">&times;</button>
    <button type="button" onclick="stepGalleryLightbox(-1)"
            class="absolute left-3 sm:left-6 top-1/2 -translate-y-1/2 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-white/15 hover:bg-white/25 text-white text-2xl flex items-center justify-center cursor-pointer"
            aria-label="Foto sebelumnya">&lsaquo;</button>
    <div class="max-w-4xl w-full flex flex-col items-center">
        <img id="lightboxImg" src="" alt="Pratinjau Galeri" class="max-h-[78vh] w-auto max-w-full rounded-2xl shadow-2xl object-contain border border-white/20">
        <p id="lightboxCaption" class="mt-3 text-sm text-white/90 text-center font-medium"></p>
        <p id="lightboxCounter" class="mt-1 text-xs text-white/60"></p>
    </div>
    <button type="button" onclick="stepGalleryLightbox(1)"
            class="absolute right-3 sm:right-6 top-1/2 -translate-y-1/2 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-white/15 hover:bg-white/25 text-white text-2xl flex items-center justify-center cursor-pointer"
            aria-label="Foto berikutnya">&rsaquo;</button>
</div>

{{-- In-Page Maps Modal (Responsive + Embedded Google Maps) --}}
<div id="mapsModal" class="fixed inset-0 z-[70] hidden items-center justify-center p-4 bg-black/75 backdrop-blur-sm opacity-0 transition-opacity duration-300" onclick="if(event.target === this) closeMapsModal()">
    <div id="mapsModalCard" class="w-full max-w-3xl rounded-2xl overflow-hidden bg-[#FFFDF9] border shadow-2xl transform scale-95 transition-transform duration-300" style="border-color: var(--tpl-secondary);">
        <div class="flex items-center justify-between px-4 py-3 text-[#FAF7F2]" style="background-color: var(--tpl-primary);">
            <button type="button" onclick="closeMapsModal()"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-white/15 hover:bg-white/25 transition cursor-pointer">
                ← Kembali
            </button>
            <h4 id="mapsModalTitle" class="text-sm font-semibold truncate px-3">Lokasi Acara</h4>
            <a id="mapsExternalLink" href="#" target="_blank" rel="noopener noreferrer"
               class="text-xs font-semibold hover:underline whitespace-nowrap" style="color: var(--tpl-secondary);">
                Buka App ↗
            </a>
        </div>
        <div class="w-full h-[65vh] min-h-[320px] bg-[#EDE3D2]">
            <iframe id="mapsModalIframe" src="" class="w-full h-full border-0" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</div>

{{-- Floating Vinyl Disc Music Player (Mendukung Preset DB, Custom Upload MP3, dan YouTube) --}}
@if(!empty($audioType))
    @if($audioType === 'audio' && !empty($audioUrl))
        <audio id="bgAudioPlayer" src="{{ $audioUrl }}" loop preload="auto"></audio>
    @elseif($audioType === 'youtube' && !empty($youtubeId))
        <div id="ytPlayerWrapper" class="fixed -left-[9999px] -top-[9999px] w-1 h-1 opacity-0 pointer-events-none" aria-hidden="true">
            <div id="ytPlayerFrame"></div>
        </div>
    @endif

    <div class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-50 flex items-center gap-2.5">
        <button id="musicToggleBtn" type="button" onclick="toggleBackgroundMusic()"
                class="group flex items-center gap-2.5 pl-2 pr-3.5 py-2 rounded-full shadow-2xl border backdrop-blur-md transition-all duration-300 hover:scale-105 cursor-pointer"
                style="background-color: color-mix(in srgb, var(--tpl-primary) 92%, #000); color: #FAF7F2; border-color: var(--tpl-secondary);"
                aria-label="Putar atau jeda musik latar">
            {{-- Vinyl Record Disc --}}
            <span id="vinylDisc" class="relative w-9 h-9 rounded-full shrink-0 flex items-center justify-center vinyl-paused shadow-inner"
                  style="background: radial-gradient(circle, var(--tpl-secondary) 0%, var(--tpl-secondary) 22%, #111 24%, #262626 42%, #111 45%, #242424 72%, #0a0a0a 100%); border: 1.5px solid var(--tpl-secondary);">
                <span class="w-2 h-2 rounded-full bg-[#111]"></span>
            </span>
            <div class="text-left max-w-[140px] sm:max-w-[190px] hidden sm:block">
                <div id="musicLabel" class="text-[11px] font-bold leading-tight truncate">Putar Musik</div>
                <div class="text-[10px] opacity-75 truncate">{{ $audioTitle }}</div>
            </div>
            <div id="musicEq" class="hidden items-end gap-0.5 h-3.5 ml-0.5">
                <span class="w-0.5 h-full rounded-full eq-bar" style="background-color: var(--tpl-secondary);"></span>
                <span class="w-0.5 h-full rounded-full eq-bar" style="background-color: var(--tpl-secondary);"></span>
                <span class="w-0.5 h-full rounded-full eq-bar" style="background-color: var(--tpl-secondary);"></span>
            </div>
            <span id="musicIcon" class="text-xs sm:hidden font-bold">▶</span>
        </button>
    </div>
@endif

<script>
    // 0. Init AOS immediately (will refresh after cover opens)
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 850,
            easing: 'ease-out-cubic',
            once: true,
            offset: 60
        });
    }

    // 1. Luxury Particle Emitter (Kelopak Bunga / Partikel Emas)
    function launchLuxuryParticles(mode) {
        const layer = document.getElementById('luxury-particles-layer');
        if (!layer) return;
        const themeMode = mode || document.body.dataset.particleTheme || 'gold';
        const palette = themeMode === 'jawa'
            ? ['#F7E7CE', '#C5A059', '#FFFDF9', '#E6C27A']
            : (themeMode === 'minang'
                ? ['#D4AF37', '#F3D97C', '#9E1C22', '#FFFDF9']
                : ['#C8A46B', '#9E3B2B', '#E8E4DC', '#171717']);

        for (let i = 0; i < 24; i++) {
            setTimeout(() => {
                const p = document.createElement('span');
                p.className = 'luxury-particle';
                const size = 6 + Math.random() * 8;
                const isPetal = i % 2 === 0;
                p.style.width = size + 'px';
                p.style.height = (isPetal ? size * 1.35 : size) + 'px';
                p.style.left = (Math.random() * 100) + 'vw';
                p.style.backgroundColor = palette[i % palette.length];
                p.style.borderRadius = isPetal ? '70% 0 70% 0' : '9999px';
                p.style.setProperty('--drift', ((Math.random() - 0.5) * 140) + 'px');
                p.style.setProperty('--spin', (180 + Math.random() * 360) + 'deg');
                p.style.animationDuration = (5.5 + Math.random() * 4.5) + 's';
                layer.appendChild(p);
                setTimeout(() => p.remove(), 10500);
            }, i * 110);
        }
    }

    // 2. "Gong" Open Invitation Gate (Mendukung Tirai Membelah / Zoom Reveal / Curtain Lift)
    let invitationOpened = false;
    function openInvitation() {
        if (invitationOpened) return;
        invitationOpened = true;

        const cover = document.getElementById('invitation-cover');
        const mainContent = document.getElementById('invitation-main');
        const curtainLeft = document.getElementById('cover-curtain-left');
        const curtainRight = document.getElementById('cover-curtain-right');
        const coverInner = document.getElementById('cover-inner-card');
        const effect = cover ? (cover.dataset.openEffect || 'curtain') : 'fade';

        document.body.classList.remove('cover-lock');

        if (mainContent) {
            mainContent.classList.remove('hidden');
            if (typeof gsap !== 'undefined') {
                gsap.fromTo(mainContent, { opacity: 0, y: 20 }, { opacity: 1, y: 0, duration: 0.9, ease: 'power3.out' });
            } else {
                mainContent.style.opacity = '1';
            }
        }

        if (cover) {
            if (effect === 'curtain' && curtainLeft && curtainRight) {
                if (coverInner && typeof gsap !== 'undefined') {
                    gsap.to(coverInner, { opacity: 0, scale: 0.9, duration: 0.45, ease: 'power2.in' });
                } else if (coverInner) {
                    coverInner.style.opacity = '0';
                }
                setTimeout(() => {
                    if (typeof gsap !== 'undefined') {
                        gsap.to(curtainLeft, { xPercent: -102, duration: 1.05, ease: 'power3.inOut' });
                        gsap.to(curtainRight, {
                            xPercent: 102,
                            duration: 1.05,
                            ease: 'power3.inOut',
                            onComplete: () => { cover.style.display = 'none'; }
                        });
                    } else {
                        curtainLeft.style.transform = 'translateX(-102%)';
                        curtainRight.style.transform = 'translateX(102%)';
                        setTimeout(() => { cover.style.display = 'none'; }, 900);
                    }
                }, 180);
            } else if (effect === 'zoom' && typeof gsap !== 'undefined') {
                gsap.to(cover, {
                    scale: 1.12,
                    opacity: 0,
                    duration: 0.85,
                    ease: 'power3.inOut',
                    onComplete: () => { cover.style.display = 'none'; }
                });
            } else if (effect === 'lift' && typeof gsap !== 'undefined') {
                gsap.to(cover, {
                    yPercent: -105,
                    duration: 0.95,
                    ease: 'power4.inOut',
                    onComplete: () => { cover.style.display = 'none'; }
                });
            } else {
                cover.style.transition = 'opacity 0.65s ease, transform 0.65s ease';
                cover.style.opacity = '0';
                cover.style.transform = 'scale(1.04)';
                setTimeout(() => { cover.style.display = 'none'; }, 650);
            }
        }

        setTimeout(() => {
            if (typeof AOS !== 'undefined') {
                AOS.refreshHard();
            }
        }, 450);

        launchLuxuryParticles(document.body.dataset.particleTheme);

        if (typeof startMusicIfReady === 'function') {
            startMusicIfReady();
        }
    }

    // 3. Real-time Countdown Timer
    (function initCountdown() {
        const target = new Date(@json($countdownIso)).getTime();
        const elDays = document.getElementById('cd-days');
        const elHours = document.getElementById('cd-hours');
        const elMinutes = document.getElementById('cd-minutes');
        const elSeconds = document.getElementById('cd-seconds');
        if (!elDays || isNaN(target)) return;

        function tick() {
            const now = Date.now();
            const diff = Math.max(0, target - now);
            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
            const mins = Math.floor((diff / (1000 * 60)) % 60);
            const secs = Math.floor((diff / 1000) % 60);
            elDays.textContent = String(days).padStart(2, '0');
            elHours.textContent = String(hours).padStart(2, '0');
            elMinutes.textContent = String(mins).padStart(2, '0');
            elSeconds.textContent = String(secs).padStart(2, '0');
        }
        tick();
        setInterval(tick, 1000);
    })();

    // 4. Copy Account Number (Amplop Digital)
    function copyWalletNumber(accNumber, bankName) {
        const notify = () => Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: 'No. rekening ' + bankName + ' disalin!',
            showConfirmButton: false,
            timer: 2200
        });
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(accNumber).then(notify).catch(() => legacyCopy(accNumber, notify));
        } else {
            legacyCopy(accNumber, notify);
        }
    }
    function legacyCopy(txt, cb) {
        const el = document.createElement('textarea');
        el.value = txt;
        el.style.position = 'fixed';
        el.style.opacity = '0';
        document.body.appendChild(el);
        el.select();
        document.execCommand('copy');
        document.body.removeChild(el);
        if (cb) cb();
    }

    // 5. Demo Notice
    function demoSubmitNotice(e, kind) {
        e.preventDefault();
        Swal.fire({
            icon: 'info',
            title: 'Mode Demo Template',
            text: 'Form ' + kind + ' tersimpan langsung ke database via AJAX pada undangan asli milik customer.',
            confirmButtonColor: getComputedStyle(document.documentElement).getPropertyValue('--tpl-primary').trim() || '#1A3C34'
        });
    }

    // 6. AJAX RSVP & Buku Tamu / Wishes Submission (Zero Page Reload)
    function escapeHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    async function submitRsvpAjax(e, form) {
        e.preventDefault();
        const btn = document.getElementById('rsvpSubmitBtn');
        const originalText = btn ? btn.textContent : '';
        if (btn) { btn.disabled = true; btn.textContent = 'Menyimpan...'; }

        try {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
            const res = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrf
                },
                body: new FormData(form)
            });
            const data = await res.json();
            if (!res.ok || !data.success) {
                const errMsg = data.message || (data.errors ? Object.values(data.errors).flat()[0] : 'Gagal menyimpan RSVP.');
                Swal.fire({ icon: 'warning', title: 'Perhatian', text: errMsg });
                return false;
            }

            const badge = document.getElementById('rsvpStatusBadge');
            if (badge && data.rsvp) {
                badge.innerHTML = 'RSVP Anda tercatat: <strong>' + escapeHtml(data.rsvp.attendance_label) + '</strong> (' + escapeHtml(data.rsvp.guest_count) + ' orang).';
                badge.classList.remove('hidden');
            }
            if (btn) btn.textContent = 'Perbarui Konfirmasi RSVP';

            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: data.message,
                showConfirmButton: false,
                timer: 2600
            });
        } catch (err) {
            form.submit();
        } finally {
            if (btn) {
                btn.disabled = false;
                if (btn.textContent === 'Menyimpan...') btn.textContent = originalText;
            }
        }
        return false;
    }

    async function submitWishAjax(e, form) {
        e.preventDefault();
        const btn = document.getElementById('wishSubmitBtn');
        const originalText = btn ? btn.textContent : '';
        if (btn) { btn.disabled = true; btn.textContent = 'Mengirim...'; }

        try {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
            const res = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrf
                },
                body: new FormData(form)
            });
            const data = await res.json();
            if (!res.ok || !data.success) {
                const errMsg = data.message || (data.errors ? Object.values(data.errors).flat()[0] : 'Gagal mengirim ucapan.');
                Swal.fire({ icon: 'warning', title: 'Perhatian', text: errMsg });
                return false;
            }

            if (data.wish) {
                const emptyState = document.getElementById('wishesEmptyState');
                if (emptyState) emptyState.remove();

                const list = document.getElementById('wishesListContainer');
                if (list) {
                    const item = document.createElement('div');
                    item.className = 'p-4 rounded-xl bg-[#FAF7F2] border border-[#E6DEC8]/80 text-left transition';
                    item.innerHTML = `
                        <div class="flex items-center justify-between gap-2">
                            <strong class="text-sm font-semibold" style="color: var(--tpl-primary);">${escapeHtml(data.wish.guest_name)}</strong>
                            <span class="text-[11px] text-[#5A6963]">${escapeHtml(data.wish.created_at_human || 'Baru saja')}</span>
                        </div>
                        <p class="text-sm mt-1.5 text-[#182621] leading-relaxed">${escapeHtml(data.wish.message)}</p>
                    `;
                    list.prepend(item);
                }

                const counter = document.getElementById('wishesTotalBadge');
                if (counter && typeof data.total_wishes !== 'undefined') {
                    counter.textContent = data.total_wishes + ' Ucapan';
                }

                if (data.is_personal_guest) {
                    const locked = document.getElementById('personalWishLockedCard');
                    if (locked) {
                        locked.innerHTML = `
                            <div class="text-xs font-semibold uppercase tracking-wider mb-1" style="color: var(--tpl-primary);">Ucapan Anda Telah Terkirim</div>
                            <p class="text-sm font-semibold text-[#182621]">${escapeHtml(data.wish.guest_name)}</p>
                            <p class="text-sm mt-1.5 text-[#5A6963] italic">"${escapeHtml(data.wish.message)}"</p>
                        `;
                        locked.classList.remove('hidden');
                        form.classList.add('hidden');
                    }
                } else {
                    const msgArea = form.querySelector('textarea[name="message"]');
                    if (msgArea) msgArea.value = '';
                }
            }

            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: data.message,
                showConfirmButton: false,
                timer: 2600
            });
        } catch (err) {
            form.submit();
        } finally {
            if (btn) {
                btn.disabled = false;
                btn.textContent = originalText;
            }
        }
        return false;
    }

    // 7. Flash Alerts fallback
    document.addEventListener('DOMContentLoaded', function () {
        @if(session('success'))
            Swal.fire({ icon: 'success', title: 'Terima Kasih', text: @json(session('success')) });
            if (document.getElementById('invitation-cover')) openInvitation();
        @endif
        @if(session('error'))
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: @json(session('error')) });
            if (document.getElementById('invitation-cover')) openInvitation();
        @endif
        @if($errors->any())
            Swal.fire({ icon: 'error', title: 'Periksa Input', text: @json($errors->first()) });
            if (document.getElementById('invitation-cover')) openInvitation();
        @endif
    });

    // 8. Unified Audio Player (HTML5 Audio Preset/MP3 + YouTube + Web Audio Fallback) + Spinning Vinyl Disc
    @if(!empty($audioType))
        const AUDIO_TYPE = @json($audioType);
        let ytPlayer = null;
        let ytApiReady = false;
        let isMusicPlaying = false;
        let fallbackAudioCtx = null;
        let fallbackTimer = null;

        function updateMusicUI(playing) {
            isMusicPlaying = playing;
            const icon = document.getElementById('musicIcon');
            const label = document.getElementById('musicLabel');
            const disc = document.getElementById('vinylDisc');
            const eq = document.getElementById('musicEq');
            if (icon) icon.textContent = playing ? '⏸' : '▶';
            if (label) label.textContent = playing ? 'Sedang Diputar' : 'Putar Musik';
            if (disc) {
                disc.classList.toggle('vinyl-spinning', playing);
                disc.classList.toggle('vinyl-paused', !playing);
            }
            if (eq) {
                eq.classList.toggle('hidden', !playing);
                eq.classList.toggle('flex', playing);
            }
        }

        function startFallbackMelody() {
            stopFallbackMelody();
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (!AudioCtx) return;
            fallbackAudioCtx = new AudioCtx();
            if (fallbackAudioCtx.state === 'suspended') fallbackAudioCtx.resume();
            const notes = [261.63, 329.63, 392.00, 523.25, 392.00, 329.63, 293.66, 392.00, 493.88, 587.33, 493.88, 392.00];
            let step = 0;
            const playNote = () => {
                if (!fallbackAudioCtx) return;
                const now = fallbackAudioCtx.currentTime;
                const osc = fallbackAudioCtx.createOscillator();
                const gain = fallbackAudioCtx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(notes[step % notes.length], now);
                gain.gain.setValueAtTime(0.001, now);
                gain.gain.exponentialRampToValueAtTime(0.10, now + 0.05);
                gain.gain.exponentialRampToValueAtTime(0.001, now + 0.72);
                osc.connect(gain);
                gain.connect(fallbackAudioCtx.destination);
                osc.start(now);
                osc.stop(now + 0.75);
                step++;
            };
            playNote();
            fallbackTimer = setInterval(playNote, 540);
        }

        function stopFallbackMelody() {
            if (fallbackTimer) { clearInterval(fallbackTimer); fallbackTimer = null; }
            if (fallbackAudioCtx) { try { fallbackAudioCtx.close(); } catch (e) {} fallbackAudioCtx = null; }
        }

        function startMusicIfReady() {
            if (AUDIO_TYPE === 'audio') {
                const audioEl = document.getElementById('bgAudioPlayer');
                if (audioEl) {
                    audioEl.volume = 0.75;
                    const playPromise = audioEl.play();
                    if (playPromise && typeof playPromise.then === 'function') {
                        playPromise.then(() => {
                            stopFallbackMelody();
                            updateMusicUI(true);
                        }).catch(() => {
                            startFallbackMelody();
                            updateMusicUI(true);
                        });
                    } else {
                        updateMusicUI(true);
                    }
                    return;
                }
            }

            if (AUDIO_TYPE === 'youtube') {
                try {
                    if (ytPlayer && ytApiReady && typeof ytPlayer.playVideo === 'function') {
                        if (typeof ytPlayer.unMute === 'function') ytPlayer.unMute();
                        if (typeof ytPlayer.setVolume === 'function') ytPlayer.setVolume(80);
                        ytPlayer.playVideo();
                        updateMusicUI(true);
                        setTimeout(() => {
                            if (isMusicPlaying && ytPlayer && typeof ytPlayer.getPlayerState === 'function' && ytPlayer.getPlayerState() !== 1) {
                                startFallbackMelody();
                            }
                        }, 1000);
                        return;
                    }
                } catch (e) {}
            }

            startFallbackMelody();
            updateMusicUI(true);
        }

        function toggleBackgroundMusic() {
            if (isMusicPlaying) {
                const audioEl = document.getElementById('bgAudioPlayer');
                if (audioEl && !audioEl.paused) audioEl.pause();
                if (ytPlayer && ytApiReady && typeof ytPlayer.pauseVideo === 'function') {
                    try { ytPlayer.pauseVideo(); } catch (e) {}
                }
                stopFallbackMelody();
                updateMusicUI(false);
            } else {
                startMusicIfReady();
            }
        }

        @if($audioType === 'youtube' && !empty($youtubeId))
            function onYouTubeIframeAPIReady() {
                try {
                    ytPlayer = new YT.Player('ytPlayerFrame', {
                        height: '1',
                        width: '1',
                        videoId: @json($youtubeId),
                        playerVars: { autoplay: 0, controls: 0, loop: 1, playlist: @json($youtubeId), rel: 0 },
                        events: {
                            onReady: function () { ytApiReady = true; },
                            onStateChange: function (e) {
                                if (e.data === YT.PlayerState.PLAYING) { stopFallbackMelody(); updateMusicUI(true); }
                                if (e.data === YT.PlayerState.PAUSED || e.data === YT.PlayerState.ENDED) updateMusicUI(false);
                            }
                        }
                    });
                } catch (err) {}
            }
            (function loadYtScript() {
                const tag = document.createElement('script');
                tag.src = 'https://www.youtube.com/iframe_api';
                tag.onerror = function () {};
                document.head.appendChild(tag);
            })();
        @endif
    @endif

    // 9. Gallery Lightbox Controller
    let lightboxImages = [];
    let lightboxIndex = 0;

    function collectGalleryItems() {
        const items = Array.from(document.querySelectorAll('[data-lightbox-src]'));
        lightboxImages = items.map(el => ({
            src: el.getAttribute('data-lightbox-src'),
            caption: el.getAttribute('data-lightbox-caption') || ''
        }));
    }

    function openGalleryLightbox(index) {
        collectGalleryItems();
        if (!lightboxImages.length) return;
        lightboxIndex = Math.max(0, Math.min(index, lightboxImages.length - 1));
        renderLightbox();
        const modal = document.getElementById('galleryLightbox');
        if (!modal) return;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        requestAnimationFrame(() => modal.classList.remove('opacity-0'));
    }

    function renderLightbox() {
        const current = lightboxImages[lightboxIndex];
        if (!current) return;
        const img = document.getElementById('lightboxImg');
        const cap = document.getElementById('lightboxCaption');
        const cnt = document.getElementById('lightboxCounter');
        if (img) img.src = current.src;
        if (cap) cap.textContent = current.caption;
        if (cnt) cnt.textContent = (lightboxIndex + 1) + ' / ' + lightboxImages.length;
    }

    function stepGalleryLightbox(delta) {
        if (!lightboxImages.length) return;
        lightboxIndex = (lightboxIndex + delta + lightboxImages.length) % lightboxImages.length;
        renderLightbox();
    }

    function closeGalleryLightbox() {
        const modal = document.getElementById('galleryLightbox');
        if (!modal) return;
        modal.classList.add('opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 280);
    }

    document.addEventListener('keydown', function (e) {
        const lb = document.getElementById('galleryLightbox');
        if (lb && !lb.classList.contains('hidden')) {
            if (e.key === 'Escape') closeGalleryLightbox();
            if (e.key === 'ArrowLeft') stepGalleryLightbox(-1);
            if (e.key === 'ArrowRight') stepGalleryLightbox(1);
        }
        const mm = document.getElementById('mapsModal');
        if (mm && !mm.classList.contains('hidden') && e.key === 'Escape') {
            closeMapsModal();
        }
    });

    // 10. In-Page Maps Modal
    function openMapsModal(url, title) {
        const modal = document.getElementById('mapsModal');
        const card = document.getElementById('mapsModalCard');
        const iframe = document.getElementById('mapsModalIframe');
        const titleEl = document.getElementById('mapsModalTitle');
        const extLink = document.getElementById('mapsExternalLink');
        if (!modal || !iframe) {
            window.open(url, '_blank');
            return;
        }
        if (titleEl) titleEl.textContent = title || 'Lokasi Acara';
        if (extLink) extLink.href = url;
        const cleanQuery = (title && !title.startsWith('http')) ? title : url;
        const embedUrl = (url && url.includes('/embed'))
            ? url
            : 'https://maps.google.com/maps?hl=id&q=' + encodeURIComponent(cleanQuery) + '&t=&z=15&ie=UTF8&iwloc=B&output=embed';
        iframe.src = embedUrl;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        requestAnimationFrame(() => {
            modal.classList.remove('opacity-0');
            if (card) card.classList.remove('scale-95');
        });
    }

    function closeMapsModal() {
        const modal = document.getElementById('mapsModal');
        const card = document.getElementById('mapsModalCard');
        const iframe = document.getElementById('mapsModalIframe');
        if (!modal) return;
        modal.classList.add('opacity-0');
        if (card) card.classList.add('scale-95');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            if (iframe) iframe.src = '';
        }, 300);
    }
</script>

<?php

namespace App\Http\Controllers;

use App\Models\Catalog;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\MusicTrack;
use App\Models\Rsvp;
use App\Models\Template;
use App\Models\Wish;
use App\Support\WeddingHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    public function index()
    {
        $catalogs = Catalog::with('template')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $templates = Template::active()->ordered()->get();
        $adminWhatsapp = WeddingHelper::adminWhatsappNumber();
        $siteName = WeddingHelper::setting('website_name', 'OurWedding');

        return view('welcome', compact('catalogs', 'templates', 'adminWhatsapp', 'siteName'));
    }

    public function demoTemplate(Request $request, string $slug)
    {
        $template = Template::where('slug', $slug)->firstOrFail();
        $themeKey = $template->resolveThemeKey();

        $invitation = new Invitation([
            'title' => 'Pernikahan Raka & Sari',
            'slug' => 'demo-' . $template->slug,
            'groom_full_name' => 'Raka Pratama Putra, S.T.',
            'groom_nickname' => 'Raka',
            'groom_father_name' => 'H. Darmawan Putra',
            'groom_mother_name' => 'Hj. Ratna Dewi',
            'bride_full_name' => 'Sari Indah Permata, S.E.',
            'bride_nickname' => 'Sari',
            'bride_father_name' => 'H. Hendra Wijaya',
            'bride_mother_name' => 'Hj. Siti Aminah',
            'thumbnail_path' => $template->thumbnail ?: 'images/default-cover.svg',
            'groom_photo' => 'images/default-groom.svg',
            'bride_photo' => 'images/default-bride.svg',
            'akad_datetime' => now()->addDays(45)->setTime(9, 0),
            'akad_address' => 'Masjid Agung Nusantara, Jl. Merdeka Raya No. 10, Jakarta Pusat',
            'akad_maps_url' => 'https://maps.google.com/?q=Masjid+Istiqlal+Jakarta',
            'reception_datetime' => now()->addDays(45)->setTime(11, 30),
            'reception_address' => 'Ballroom Gedung Adat Nusantara, Jl. Jenderal Sudirman Kav. 25, Jakarta',
            'reception_maps_url' => 'https://maps.google.com/?q=Jakarta+Convention+Center',
            'youtube_music_url' => 'https://youtu.be/8_E_IKKnjeY?si=bCEpbMGzRzYqtZp4',
            'status' => 'published',
        ]);

        $invitation->setRelation('template', $template);

        if (Schema::hasTable('music_tracks')) {
            $presetTrack = MusicTrack::active()
                ->where('culture_tag', $themeKey)
                ->first() ?? MusicTrack::active()->ordered()->first();
            if ($presetTrack) {
                $invitation->setRelation('musicTrack', $presetTrack);
            }
        }

        $invitation->setRelation('stories', collect([
            (object) [
                'title' => 'Pertama Bertemu',
                'period' => 'Oktober 2022',
                'story_date' => null,
                'description' => 'Dipertemukan dalam sebuah acara seminar arsitektur budaya Nusantara yang mengawali perbincangan hangat kami.',
                'sort_order' => 1,
            ],
            (object) [
                'title' => 'Menjalin Komitmen',
                'period' => 'Juni 2024',
                'story_date' => null,
                'description' => 'Dua keluarga bersilaturahmi dan saling merestui langkah kami menuju jenjang yang lebih serius.',
                'sort_order' => 2,
            ],
            (object) [
                'title' => 'Lamaran & Menuju Halal',
                'period' => 'Januari 2026',
                'story_date' => null,
                'description' => 'Dengan niat tulus mengharap ridho Allah SWT, kami mengikat janji suci untuk membangun rumah tangga.',
                'sort_order' => 3,
            ],
        ]));

        $invitation->setRelation('galleries', collect([
            (object) ['image_path' => 'images/gallery-1.svg', 'caption' => 'Momen Pertunangan', 'is_active' => true],
            (object) ['image_path' => 'images/gallery-2.svg', 'caption' => 'Prewedding Adat', 'is_active' => true],
            (object) ['image_path' => 'images/gallery-3.svg', 'caption' => 'Busana Tradisional', 'is_active' => true],
            (object) ['image_path' => $template->thumbnail ?: 'images/default-cover.svg', 'caption' => 'Menuju Hari Bahagia', 'is_active' => true],
        ]));

        $invitation->setRelation('wallets', collect([
            (object) ['bank_name' => 'Bank Syariah Indonesia (BSI)', 'account_number' => '7123456789', 'account_name' => 'Raka Pratama Putra', 'is_active' => true, 'sort_order' => 1],
            (object) ['bank_name' => 'Bank Central Asia (BCA)', 'account_number' => '5410987654', 'account_name' => 'Sari Indah Permata', 'is_active' => true, 'sort_order' => 2],
        ]));

        $visibleWishes = collect([
            (object) ['guest_name' => 'Ahmad Fauzi', 'message' => 'Barakallahu lakuma wa baraka alaikuma. Semoga menjadi keluarga sakinah mawaddah warahmah!', 'created_at' => now()->subHours(3), 'is_visible' => true],
            (object) ['guest_name' => 'Nadia Putri', 'message' => 'Selamat menempuh hidup baru Raka & Sari! Bahagia selalu hingga akhir hayat.', 'created_at' => now()->subDay(), 'is_visible' => true],
        ]);

        $demoGuestName = trim((string) $request->query('to', '')) ?: 'Bapak Budi Santoso & Keluarga';

        return view($template->resolveViewName(), [
            'invitation' => $invitation,
            'template' => $template,
            'isDemo' => true,
            'isDemoMode' => true,
            'guest' => null,
            'guestName' => $demoGuestName,
            'visibleWishes' => $visibleWishes,
            'existingPersonalWish' => null,
            'existingPersonalRsvp' => null,
        ]);
    }

    public function showPublicInvitation(Request $request, string $slug, ?string $guestCode = null)
    {
        $invitation = Invitation::with([
            'template',
            'musicTrack',
            'stories' => fn ($q) => $q->orderBy('sort_order')->orderBy('id'),
            'galleries' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')->orderBy('id'),
            'wallets' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')->orderBy('id'),
            'wishes' => fn ($q) => $q->where('is_visible', true)->latest('id'),
        ])->where('slug', $slug)->firstOrFail();

        if ($invitation->isExpired()) {
            return view('templates.expired', compact('invitation'));
        }

        $code = $guestCode ?: $request->query('to');
        $guest = null;

        if (!empty($code)) {
            $guest = Guest::where('invitation_id', $invitation->id)
                ->where('invitation_code', $code)
                ->first();
        }

        $existingPersonalWish = null;
        $existingPersonalRsvp = null;

        if ($guest) {
            $existingPersonalWish = Wish::where('invitation_id', $invitation->id)
                ->where('guest_id', $guest->id)
                ->latest('id')
                ->first();

            $existingPersonalRsvp = Rsvp::where('invitation_id', $invitation->id)
                ->where('guest_id', $guest->id)
                ->latest('id')
                ->first();
        }

        $template = $invitation->template;
        $viewName = $template ? $template->resolveViewName() : 'templates.jawa';

        $rawToParam = trim((string) ($request->query('to') ?: $request->query('tamu') ?: ''));

        return view($viewName, [
            'invitation' => $invitation,
            'template' => $template,
            'isDemo' => false,
            'isDemoMode' => false,
            'guest' => $guest,
            'guestName' => $guest?->name ?? ($rawToParam !== '' ? $rawToParam : null),
            'visibleWishes' => $invitation->wishes,
            'existingPersonalWish' => $existingPersonalWish,
            'existingPersonalRsvp' => $existingPersonalRsvp,
        ]);
    }

    public function storeRsvp(Request $request, string $slug)
    {
        $wantsJson = $request->expectsJson() || $request->ajax();
        $invitation = Invitation::where('slug', $slug)->firstOrFail();
        if ($invitation->isExpired()) {
            $msg = 'Masa tayang undangan ini telah berakhir.';
            return $wantsJson ? response()->json(['success' => false, 'message' => $msg], 403) : back()->with('error', $msg);
        }

        $rateKey = 'rsvp:' . $invitation->id . ':' . $request->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 10)) {
            $msg = 'Terlalu banyak percobaan. Silakan coba beberapa saat lagi.';
            return $wantsJson ? response()->json(['success' => false, 'message' => $msg], 429) : back()->with('error', $msg);
        }
        RateLimiter::hit($rateKey, 60);

        $validated = $request->validate([
            'guest_name' => 'required|string|max:150',
            'phone' => 'nullable|string|max:25',
            'attendance' => 'required|in:attending,not_attending,undecided',
            'guest_count' => 'required|integer|min:1|max:20',
            'guest_code' => 'nullable|string|max:100',
        ]);

        $guest = null;
        if (!empty($validated['guest_code'])) {
            $guest = Guest::where('invitation_id', $invitation->id)
                ->where('invitation_code', $validated['guest_code'])
                ->first();
        }

        $guestCount = $validated['attendance'] === 'not_attending' ? 0 : (int) $validated['guest_count'];

        if ($guest) {
            $rsvp = Rsvp::updateOrCreate(
                [
                    'invitation_id' => $invitation->id,
                    'guest_id' => $guest->id,
                ],
                [
                    'guest_name' => $guest->name,
                    'phone' => $validated['phone'] ?? $guest->phone,
                    'attendance' => $validated['attendance'],
                    'guest_count' => $guestCount,
                    'responded_at' => now(),
                ]
            );
        } else {
            $rsvp = Rsvp::create([
                'invitation_id' => $invitation->id,
                'guest_id' => null,
                'guest_name' => $validated['guest_name'],
                'phone' => $validated['phone'] ?? null,
                'attendance' => $validated['attendance'],
                'guest_count' => $guestCount,
                'responded_at' => now(),
            ]);
        }

        $successMsg = 'Konfirmasi kehadiran (RSVP) Anda berhasil disimpan!';
        if ($wantsJson) {
            $attendanceLabel = match ($rsvp->attendance) {
                'attending' => 'Hadir',
                'not_attending' => 'Tidak Hadir',
                default => 'Ragu-ragu',
            };
            return response()->json([
                'success' => true,
                'message' => $successMsg,
                'rsvp' => [
                    'guest_name' => $rsvp->guest_name,
                    'attendance' => $rsvp->attendance,
                    'attendance_label' => $attendanceLabel,
                    'guest_count' => $rsvp->guest_count,
                ],
            ]);
        }

        return back()->with('success', $successMsg);
    }

    public function storeWish(Request $request, string $slug)
    {
        $wantsJson = $request->expectsJson() || $request->ajax();
        $invitation = Invitation::where('slug', $slug)->firstOrFail();
        if ($invitation->isExpired()) {
            $msg = 'Masa tayang undangan ini telah berakhir.';
            return $wantsJson ? response()->json(['success' => false, 'message' => $msg], 403) : back()->with('error', $msg);
        }

        // Honeypot check
        if ($request->filled('website')) {
            $msg = 'Permintaan ditolak.';
            return $wantsJson ? response()->json(['success' => false, 'message' => $msg], 422) : back()->with('error', $msg);
        }

        $rateKey = 'wish:' . $invitation->id . ':' . $request->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            $msg = 'Mohon tunggu sebentar sebelum mengirim ucapan lagi.';
            return $wantsJson ? response()->json(['success' => false, 'message' => $msg], 429) : back()->with('error', $msg);
        }
        RateLimiter::hit($rateKey, 60);

        $validated = $request->validate([
            'guest_name' => 'required|string|max:120',
            'message' => 'required|string|max:600',
            'guest_code' => 'nullable|string|max:100',
        ]);

        $guest = null;
        if (!empty($validated['guest_code'])) {
            $guest = Guest::where('invitation_id', $invitation->id)
                ->where('invitation_code', $validated['guest_code'])
                ->first();
        }

        if ($guest) {
            $alreadySent = Wish::where('invitation_id', $invitation->id)
                ->where('guest_id', $guest->id)
                ->exists();

            if ($alreadySent) {
                $msg = 'Anda sudah mengirimkan ucapan untuk undangan ini.';
                return $wantsJson ? response()->json(['success' => false, 'message' => $msg], 422) : back()->with('error', $msg);
            }
        }

        $wish = Wish::create([
            'invitation_id' => $invitation->id,
            'guest_id' => $guest?->id,
            'guest_name' => $guest ? $guest->name : $validated['guest_name'],
            'message' => strip_tags($validated['message']),
            'is_approved' => true,
            'is_visible' => true,
        ]);

        $successMsg = 'Terima kasih! Ucapan dan doa Anda telah tampil di undangan.';
        if ($wantsJson) {
            $totalWishes = Wish::where('invitation_id', $invitation->id)->where('is_visible', true)->count();
            return response()->json([
                'success' => true,
                'message' => $successMsg,
                'is_personal_guest' => (bool) $guest,
                'total_wishes' => $totalWishes,
                'wish' => [
                    'id' => $wish->id,
                    'guest_name' => $wish->guest_name,
                    'message' => $wish->message,
                    'created_at_human' => 'Baru saja',
                ],
            ], 201);
        }

        return back()->with('success', $successMsg);
    }
}

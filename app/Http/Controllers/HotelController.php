<?php

namespace App\Http\Controllers;

use App\Models\DiningVenue;
use App\Models\Facility;
use App\Models\Gallery;
use App\Models\Inquiry;
use App\Models\MiceVenue;
use App\Models\Promo;
use App\Models\Room;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\VirtualTourScene;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HotelController extends Controller
{
    public function home(): View
    {
        return view('hotel.home', [
            'rooms' => Room::query()->with('virtualTourScene')->orderBy('sort_order')->get(),
            'miceVenues' => MiceVenue::query()->with('virtualTourScene')->orderBy('sort_order')->get(),
            'diningVenues' => DiningVenue::query()->orderBy('sort_order')->get(),
            'facilities' => Facility::query()->orderBy('sort_order')->get(),
            'promos' => Promo::query()->where('is_active', true)->latest()->get(),
            'scenes' => VirtualTourScene::query()->orderBy('sort_order')->get(),
            'galleries' => Gallery::query()->orderBy('sort_order')->get(),
            'testimonials' => Testimonial::query()->where('is_published', true)->latest()->get(),
        ]);
    }

    public function roomDetail(string $slug): View
    {
        $room = Room::query()->with('virtualTourScene')->where('slug', $slug)->firstOrFail();
        $otherRooms = Room::query()->where('id', '!=', $room->id)->orderBy('sort_order')->take(3)->get();

        return view('hotel.room-detail', [
            'room' => $room,
            'otherRooms' => $otherRooms,
        ]);
    }

    public function virtualTour(?string $slug = null): View
    {
        $scenes = VirtualTourScene::query()->orderBy('sort_order')->get();
        $activeScene = $slug
            ? $scenes->firstWhere('slug', $slug) ?? $scenes->first()
            : ($scenes->firstWhere('is_default', true) ?? $scenes->first());

        return view('hotel.virtual-tour', [
            'scenes' => $scenes,
            'activeScene' => $activeScene,
        ]);
    }

    public function storeInquiry(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'inquiry_type' => ['required', 'string', 'in:room,mice,dining,promo,general'],
            'reference_name' => ['nullable', 'string', 'max:1000'],
            'guest_name' => ['required', 'string', 'max:150'],
            'guest_phone' => ['required', 'string', 'max:30'],
            'guest_email' => ['nullable', 'email', 'max:150'],
            'check_in' => ['nullable', 'date'],
            'check_out' => ['nullable', 'date', 'after_or_equal:check_in'],
            'guests_count' => ['nullable', 'integer', 'min:1', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $inquiry = Inquiry::query()->create([
            ...$validated,
            'guests_count' => $validated['guests_count'] ?? 2,
            'status' => 'baru',
        ]);

        $waNumber = preg_replace('/\D+/', '', (string) SiteSetting::getValue('whatsapp_number', '6281234567890'));
        $siteName = SiteSetting::getValue('site_name', 'Grand Master Hotel Purwodadi');

        $lines = [
            "Halo Tim Reservasi *{$siteName}* 👋",
            "Saya ingin melakukan permintaan reservasi/informasi:",
            "",
            "• *Nama:* {$inquiry->guest_name}",
            "• *No. HP:* {$inquiry->guest_phone}",
            "• *Kategori:* " . strtoupper($inquiry->inquiry_type),
        ];

        if ($inquiry->reference_name) {
            $lines[] = "• *Pilihan:* {$inquiry->reference_name}";
        }
        if ($inquiry->check_in) {
            $lines[] = "• *Check-in:* " . $inquiry->check_in->format('d M Y');
        }
        if ($inquiry->check_out) {
            $lines[] = "• *Check-out:* " . $inquiry->check_out->format('d M Y');
        }
        if ($inquiry->guests_count) {
            $lines[] = "• *Jumlah Tamu:* {$inquiry->guests_count} orang";
        }
        if ($inquiry->notes) {
            $lines[] = "• *Catatan:* {$inquiry->notes}";
        }
        $lines[] = "";
        $lines[] = "Mohon informasi ketersediaan dan penawaran terbaiknya. Terima kasih! (Ref: #GMH-{$inquiry->id})";

        $waUrl = 'https://wa.me/' . $waNumber . '?text=' . rawurlencode(implode("\n", $lines));

        return redirect()->away($waUrl);
    }
}

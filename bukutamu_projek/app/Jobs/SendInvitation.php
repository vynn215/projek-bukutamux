<?php

namespace App\Jobs;

use App\Models\Guest;
use App\Models\Setting;
use App\Services\Notifier;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendInvitation implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $guestId, public string $channel) {}

    public const DEFAULT_TEMPLATE = "Yth. {nama},\n\nAnda diundang ke {acara}{tanggal}.\nBuka undangan, konfirmasi kehadiran & lihat QR Code check-in Anda di:\n{link}\n\nTunjukkan QR Code tersebut kepada petugas saat tiba. Terima kasih 🙏";

    public static function render(Guest $g): string
    {
        return strtr(Setting::val('invitation_template', self::DEFAULT_TEMPLATE), [
            '{nama}' => $g->name,
            '{acara}' => $g->event->name,
            '{tanggal}' => $g->event->starts_at ? ' pada '.$g->event->starts_at->translatedFormat('l, d F Y H:i') : '',
            '{link}' => route('guest.invitation', $g->code),
        ]);
    }

    public function handle(Notifier $n): void
    {
        $g = Guest::with('event')->find($this->guestId);
        if (! $g) {
            return;
        }
        $text = self::render($g);
        if (in_array($this->channel, ['wa', 'both'])) {
            $n->whatsapp($g->phone, $text);
        }
        if (in_array($this->channel, ['email', 'both'])) {
            $n->mail($g->email, 'Undangan: '.$g->event->name, $text);
        }
        $g->update(['invited_at' => now()]);
    }
}

<?php

namespace App\Services;

use App\Models\Guest;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

/**
 * WhatsApp memakai gateway Fonnte (https://fonnte.com). Ganti isi whatsapp()
 * bila memakai provider lain (Wablas, Twilio, WhatsApp Cloud API, dll).
 */
class Notifier
{
    public function phone(string $p): string
    {
        $p = preg_replace('/\D/', '', $p);
        return str_starts_with($p, '0') ? '62'.substr($p, 1) : $p;
    }

    public function whatsapp(?string $to, string $text): void
    {
        $token = Setting::val('fonnte_token');
        if (! $to || ! $token) {
            return;
        }
        Http::withHeaders(['Authorization' => $token])->asForm()
            ->post('https://api.fonnte.com/send', ['target' => $this->phone($to), 'message' => $text]);
    }

    public function mail(?string $to, string $subject, string $text): void
    {
        if (! $to) {
            return;
        }
        Mail::raw($text, fn ($m) => $m->to($to)->subject($subject));
    }

    public function slack(string $text): void
    {
        if ($url = Setting::val('slack_webhook')) {
            Http::post($url, ['text' => $text]);
        }
    }

    /** Beri tahu tuan rumah (karyawan yang dituju) bahwa tamu sudah tiba di lobi. */
    public function hostArrived(Guest $g): void
    {
        if (! $g->host_name && ! $g->host_phone && ! $g->host_email) {
            return;
        }
        try {
            $text = "📍 Tamu Anda sudah tiba di lobi\n"
                ."Nama: {$g->name}\n"
                .($g->institution ? "Instansi: {$g->institution}\n" : '')
                .($g->purpose ? "Keperluan: {$g->purpose}\n" : '')
                .'Waktu: '.($g->checked_in_at ?? now())->format('d M Y H:i');

            $this->whatsapp($g->host_phone, $text);
            $this->mail($g->host_email, 'Tamu tiba: '.$g->name, $text);
            $this->slack("*{$g->host_name}* — ".str_replace("\n", ' | ', $text));
        } catch (\Throwable $e) {
            report($e); // notifikasi gagal tidak boleh menggagalkan check-in
        }
    }
}

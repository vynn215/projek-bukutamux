<?php

namespace App\Models;

use App\Services\Notifier;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Guest extends Model
{
    protected $guarded = [];

    protected $casts = [
        'custom' => 'array', 'message_approved' => 'boolean',
        'checked_in_at' => 'datetime', 'checked_out_at' => 'datetime',
        'nda_accepted_at' => 'datetime', 'invited_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Guest $g) {
            $g->code ??= strtoupper(Str::random(10));
        });
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    /** Resepsionis hanya melihat data hari ini; Super Admin melihat semua. */
    public function scopeVisibleTo($q, $user)
    {
        if ($user && $user->role === 'receptionist') {
            $q->where(fn ($w) => $w->whereDate('created_at', today())->orWhereDate('checked_in_at', today()));
        }
        return $q;
    }

    public function scopeFilter($q, Request $r)
    {
        return $q
            ->when($r->q, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%$s%")->orWhere('phone', 'like', "%$s%")
                ->orWhere('email', 'like', "%$s%")->orWhere('institution', 'like', "%$s%")))
            ->when($r->event_id, fn ($q, $v) => $q->where('event_id', $v))
            ->when($r->status, fn ($q, $v) => $q->where('status', $v))
            ->when($r->category, fn ($q, $v) => $q->where('category', $v))
            ->when($r->purpose, fn ($q, $v) => $q->where('purpose', 'like', "%$v%"))
            ->when($r->from, fn ($q, $v) => $q->whereDate('created_at', '>=', $v))
            ->when($r->to, fn ($q, $v) => $q->whereDate('created_at', '<=', $v));
    }

    public function getDurationAttribute(): ?string
    {
        if (! $this->checked_in_at || ! $this->checked_out_at) {
            return null;
        }
        $m = (int) $this->checked_in_at->diffInMinutes($this->checked_out_at, true);
        return intdiv($m, 60).'j '.($m % 60).'m';
    }

    public function getStatusLabelAttribute(): string
    {
        return ['invited' => 'Diundang', 'checked_in' => 'Di dalam', 'checked_out' => 'Sudah keluar'][$this->status] ?? $this->status;
    }

    public function getSelfieUrlAttribute(): ?string
    {
        return $this->selfie_path ? Storage::disk('public')->url($this->selfie_path) : null;
    }

    public function getSignatureUrlAttribute(): ?string
    {
        return $this->signature_path ? Storage::disk('public')->url($this->signature_path) : null;
    }

    public function checkIn(): bool
    {
        if ($this->status === 'checked_in') {
            return false;
        }
        $this->update(['status' => 'checked_in', 'checked_in_at' => now(), 'checked_out_at' => null]);
        app(Notifier::class)->hostArrived($this);
        return true;
    }

    public function checkOut(): bool
    {
        if ($this->status !== 'checked_in') {
            return false;
        }
        $this->update(['status' => 'checked_out', 'checked_out_at' => now()]);
        return true;
    }

    /** Dipakai halaman scan (admin & kiosk). */
    public function applyScan(string $action): array
    {
        if ($action === 'out') {
            return $this->checkOut()
                ? ['ok' => true, 'message' => "Sampai jumpa, {$this->name}! Check-out tercatat (durasi {$this->fresh()->duration})."]
                : ['ok' => false, 'message' => "{$this->name} belum check-in atau sudah check-out."];
        }
        return $this->checkIn()
            ? ['ok' => true, 'message' => "Selamat datang, {$this->name}! Check-in berhasil."]
            : ['ok' => false, 'message' => "{$this->name} sudah check-in sebelumnya."];
    }

    /** Simpan gambar data-URL (selfie/tanda tangan) ke storage publik. */
    public static function storeImage(?string $dataUrl, string $dir): ?string
    {
        if (! $dataUrl || ! preg_match('#^data:image/(png|jpe?g|webp);base64,#', $dataUrl, $m)) {
            return null;
        }
        $bin = base64_decode(substr($dataUrl, strpos($dataUrl, ',') + 1), true);
        if ($bin === false || strlen($bin) > 2_000_000) {
            return null;
        }
        $ext = $m[1] === 'jpeg' ? 'jpg' : $m[1];
        $path = $dir.'/'.Str::random(24).'.'.$ext;
        Storage::disk('public')->put($path, $bin);
        return $path;
    }
}

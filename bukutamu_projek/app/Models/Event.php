<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $guarded = [];

    protected $casts = [
        'starts_at' => 'datetime',
        'custom_fields' => 'array',
        'is_active' => 'boolean', 'show_wishes' => 'boolean', 'require_nda' => 'boolean',
        'require_selfie' => 'boolean', 'require_signature' => 'boolean',
        'ask_host' => 'boolean', 'auto_print_badge' => 'boolean',
    ];

    public function guests()
    {
        return $this->hasMany(Guest::class);
    }

    public function getNdaContentAttribute(): string
    {
        return $this->nda_text ?: Setting::val('default_nda', 'Dengan mencentang, saya menyetujui tata tertib dan ketentuan keamanan yang berlaku.');
    }
}

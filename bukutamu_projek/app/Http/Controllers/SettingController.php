<?php

namespace App\Http\Controllers;

use App\Jobs\SendInvitation;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    private const TEXT_KEYS = ['brand_name', 'primary_color', 'fonnte_token', 'slack_webhook', 'kiosk_pin', 'default_nda', 'invitation_template'];

    public function edit()
    {
        return view('admin.settings', ['s' => Setting::map(), 'defaultTemplate' => SendInvitation::DEFAULT_TEMPLATE]);
    }

    public function update(Request $r)
    {
        $r->validate([
            'brand_name' => 'nullable|max:80', 'primary_color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'kiosk_pin' => 'nullable|digits_between:4,8', 'slack_webhook' => 'nullable|url',
            'logo' => 'nullable|image|max:2048', 'background' => 'nullable|image|max:4096',
        ]);
        foreach (self::TEXT_KEYS as $k) {
            if ($r->has($k)) {
                Setting::set($k, $r->input($k));
            }
        }
        foreach (['logo', 'background'] as $k) {
            if ($r->hasFile($k)) {
                Setting::set($k, $r->file($k)->store('branding', 'public'));
            }
        }
        return back()->with('ok', 'Pengaturan disimpan.');
    }
}

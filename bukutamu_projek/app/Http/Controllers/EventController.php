<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EventController extends Controller
{
    public function index()
    {
        return view('admin.events.index', ['events' => Event::withCount('guests')->latest()->get()]);
    }

    public function create()
    {
        return view('admin.events.form', ['event' => new Event(['type' => 'office', 'is_active' => true])]);
    }

    public function store(Request $r)
    {
        Event::create($this->data($r));
        return redirect()->route('admin.events.index')->with('ok', 'Acara dibuat.');
    }

    public function edit(Event $event)
    {
        return view('admin.events.form', compact('event'));
    }

    public function update(Request $r, Event $event)
    {
        $event->update($this->data($r, $event));
        return redirect()->route('admin.events.index')->with('ok', 'Acara diperbarui.');
    }

    public function destroy(Event $event)
    {
        $event->delete();
        return back()->with('ok', 'Acara dihapus beserta data tamunya.');
    }

    private function data(Request $r, ?Event $event = null): array
    {
        $v = $r->validate([
            'name' => 'required|string|max:150',
            'slug' => ['nullable', 'alpha_dash', Rule::unique('events', 'slug')->ignore($event?->id)],
            'type' => 'required|in:office,event',
            'starts_at' => 'nullable|date',
            'location' => 'nullable|string|max:200',
            'nda_text' => 'nullable|string|max:5000',
        ]);

        $fields = collect($r->input('fields', []))
            ->filter(fn ($f) => filled($f['label'] ?? null))
            ->map(fn ($f) => [
                'key' => Str::slug($f['label'], '_'),
                'label' => $f['label'],
                'type' => in_array($f['type'] ?? 'text', ['text', 'textarea', 'number', 'select']) ? $f['type'] : 'text',
                'required' => ! empty($f['required']),
                'options' => $f['options'] ?? '',
            ])->values()->all();

        $flags = collect(['is_active', 'show_wishes', 'require_nda', 'require_selfie', 'require_signature', 'ask_host', 'auto_print_badge'])
            ->mapWithKeys(fn ($k) => [$k => $r->boolean($k)])->all();

        return $v + $flags + [
            'slug' => $v['slug'] ?: $event?->slug ?: Str::slug($v['name']).'-'.Str::lower(Str::random(4)),
            'custom_fields' => $fields,
        ];
    }
}

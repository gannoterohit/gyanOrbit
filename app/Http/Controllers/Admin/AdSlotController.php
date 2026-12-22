<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdSlot;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdSlotController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->hasPermission('ads.manage'), 403);

        return view('admin.ads.index', [
            'slots' => AdSlot::query()->orderBy('placement')->orderBy('priority')->get(),
            'placements' => AdSlot::PLACEMENTS,
        ]);
    }

    public function store(Request $request, ActivityLogger $logger): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('ads.manage'), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'placement' => ['required', Rule::in(array_keys(AdSlot::PLACEMENTS))],
            'ad_code' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'priority' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $slot = AdSlot::query()->create([
            'name' => trim($validated['name']),
            'placement' => $validated['placement'],
            'ad_code' => $validated['ad_code'] ?? null,
            'is_active' => (bool) ($validated['is_active'] ?? false),
            'priority' => (int) ($validated['priority'] ?? 0),
        ]);

        $logger->log('ad_slot.created', "Created ad slot {$slot->name}", $slot, [], $request->user());

        return back()->with('status', 'Advertisement slot created.');
    }

    public function update(Request $request, AdSlot $ad, ActivityLogger $logger): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('ads.manage'), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'placement' => ['required', Rule::in(array_keys(AdSlot::PLACEMENTS))],
            'ad_code' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'priority' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $ad->update([
            'name' => trim($validated['name']),
            'placement' => $validated['placement'],
            'ad_code' => $validated['ad_code'] ?? null,
            'is_active' => (bool) ($validated['is_active'] ?? false),
            'priority' => (int) ($validated['priority'] ?? 0),
        ]);

        $logger->log('ad_slot.updated', "Updated ad slot {$ad->name}", $ad, [], $request->user());

        return back()->with('status', 'Advertisement slot updated.');
    }

    public function destroy(Request $request, AdSlot $ad, ActivityLogger $logger): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('ads.manage'), 403);
        $name = $ad->name;
        $ad->delete();
        $logger->log('ad_slot.deleted', "Deleted ad slot {$name}", null, [], $request->user());

        return back()->with('status', 'Advertisement slot deleted.');
    }
}

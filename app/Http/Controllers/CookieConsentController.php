<?php

namespace App\Http\Controllers;

use App\Models\CookieConsent;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CookieConsentController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'visitor_id' => ['nullable', 'string', 'max:64', 'regex:/^[a-zA-Z0-9\-_]+$/'],
            'analytics' => ['required', 'boolean'],
            'functional' => ['required', 'boolean'],
            'advertising' => ['required', 'boolean'],
            'performance' => ['required', 'boolean'],
        ]);

        $analytics = (bool) $validated['analytics'];
        $functional = (bool) $validated['functional'];
        $advertising = (bool) $validated['advertising'];
        $performance = (bool) $validated['performance'];

        $allOn = $analytics && $functional && $advertising && $performance;
        $allOff = ! $analytics && ! $functional && ! $advertising && ! $performance;
        $status = $allOn ? 'accepted_all' : ($allOff ? 'essential_only' : 'custom');

        $policyVersion = (string) (Setting::value('cookie_policy_version', '1.0') ?: '1.0');
        $visitorId = ! empty($validated['visitor_id']) ? $validated['visitor_id'] : Str::uuid()->toString();

        CookieConsent::query()->create([
            'visitor_id' => $visitorId,
            'status' => $status,
            'analytics' => $analytics,
            'functional' => $functional,
            'advertising' => $advertising,
            'performance' => $performance,
            'policy_version' => $policyVersion,
            'consented_at' => now(),
        ]);

        return response()->json([
            'ok' => true,
            'visitor_id' => $visitorId,
            'status' => $status,
            'policy_version' => $policyVersion,
            'categories' => [
                'essential' => true,
                'analytics' => $analytics,
                'functional' => $functional,
                'advertising' => $advertising,
                'performance' => $performance,
            ],
        ]);
    }
}

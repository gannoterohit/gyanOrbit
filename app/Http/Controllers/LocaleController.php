<?php

namespace App\Http\Controllers;

use App\Models\PostTranslation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LocaleController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'locale' => ['required', 'string', Rule::in(array_keys(config('gyanorbit.locales', [])))],
        ]);

        $targetLocale = $validated['locale'];
        $request->session()->put('locale', $targetLocale);

        // If user switched language while reading an article (/{locale}/{slug}),
        // redirect straight to that article's translated URL instead of staying on the old locale URL.
        $previous = url()->previous();
        $prevPath = trim((string) parse_url($previous, PHP_URL_PATH), '/');
        $basePath = trim((string) parse_url(url('/'), PHP_URL_PATH), '/');
        if ($basePath !== '' && str_starts_with($prevPath, $basePath.'/')) {
            $prevPath = substr($prevPath, strlen($basePath) + 1);
        }

        if (preg_match('#^(en|hi|hi-latn)/([^/]+)$#i', $prevPath, $m)) {
            $prevLocale = match (strtolower($m[1])) {
                'en' => 'en',
                'hi' => 'hi',
                'hi-latn' => 'hi-Latn',
                default => 'en',
            };
            $prevSlug = $m[2];

            $currentTr = PostTranslation::query()
                ->where('locale', $prevLocale)
                ->where('slug', $prevSlug)
                ->first();

            if ($currentTr) {
                $targetTr = PostTranslation::query()
                    ->where('post_id', $currentTr->post_id)
                    ->where('locale', $targetLocale)
                    ->where('status', 'published')
                    ->first();

                if ($targetTr) {
                    return redirect()->route('article.show', [
                        'locale' => strtolower($targetTr->locale),
                        'slug' => $targetTr->slug,
                    ]);
                }
            }
        }

        return back();
    }
}

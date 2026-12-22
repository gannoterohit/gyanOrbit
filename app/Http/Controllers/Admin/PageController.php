<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Page::class);

        return view('admin.pages.index', [
            'pages' => Page::query()->with('translations')->orderBy('display_order')->get(),
        ]);
    }

    public function edit(Page $page): View
    {
        $this->authorize('update', $page);
        $page->load('translations');

        return view('admin.pages.edit', [
            'page' => $page,
            'locales' => config('gyanorbit.locales', []),
        ]);
    }

    public function toggle(Request $request, Page $page, ActivityLogger $logger): RedirectResponse
    {
        $this->authorize('update', $page);

        $next = $page->status === 'published' ? 'draft' : 'published';
        $page->update(['status' => $next]);

        \Illuminate\Support\Facades\Cache::forget(\App\Http\Controllers\SeoController::SITEMAP_CACHE_KEY);
        $logger->log('page.toggled', "Page {$page->slug} set to {$next}", $page, [], $request->user());

        return back()->with('status', "Page {$page->slug} is now {$next}.");
    }

    public function update(Request $request, Page $page, ActivityLogger $logger): RedirectResponse
    {
        $this->authorize('update', $page);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['published', 'draft'])],
            'show_in_footer' => ['nullable', 'boolean'],
            'display_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'translations' => ['required', 'array'],
            'translations.en.title' => ['required', 'string', 'max:160'],
            'translations.*.title' => ['nullable', 'string', 'max:160'],
            'translations.*.content' => ['nullable', 'string'],
            'translations.*.seo_title' => ['nullable', 'string', 'max:160'],
            'translations.*.seo_description' => ['nullable', 'string', 'max:320'],
        ]);

        DB::transaction(function () use ($page, $validated) {
            $page->update([
                'status' => $validated['status'],
                'show_in_footer' => (bool) ($validated['show_in_footer'] ?? false),
                'display_order' => (int) ($validated['display_order'] ?? 0),
            ]);

            foreach (array_keys(config('gyanorbit.locales', ['en' => []])) as $locale) {
                $row = $validated['translations'][$locale] ?? null;
                $title = trim((string) ($row['title'] ?? ''));
                if ($title === '') {
                    continue;
                }

                $page->translations()->updateOrCreate(
                    ['locale' => $locale],
                    [
                        'title' => $title,
                        'content' => $row['content'] ?? null,
                        'seo_title' => $row['seo_title'] ?? null,
                        'seo_description' => $row['seo_description'] ?? null,
                    ],
                );
            }
        });

        $logger->log('page.updated', "Updated page {$page->slug}", $page, [], $request->user());
        \Illuminate\Support\Facades\Cache::forget(\App\Http\Controllers\SeoController::SITEMAP_CACHE_KEY);

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('status', 'Page updated.');
    }
}

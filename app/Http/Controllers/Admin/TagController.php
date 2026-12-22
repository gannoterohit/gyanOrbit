<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use App\Models\TagTranslation;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TagController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Tag::class);

        return view('admin.tags.index', [
            'tags' => Tag::query()
                ->with('translations')
                ->withCount('posts')
                ->orderBy('slug')
                ->paginate(30),
            'locales' => config('gyanorbit.locales', []),
        ]);
    }

    public function store(Request $request, ActivityLogger $logger): RedirectResponse
    {
        $this->authorize('create', Tag::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'slug' => ['nullable', 'string', 'max:120', 'unique:tags,slug'],
            'hi_name' => ['nullable', 'string', 'max:80'],
            'hi_latn_name' => ['nullable', 'string', 'max:80'],
        ]);

        $slug = $this->uniqueTagSlug(($validated['slug'] ?? null) ?: $validated['name']);

        $tag = Tag::query()->create(['slug' => $slug]);
        $tag->translations()->updateOrCreate(
            ['locale' => 'en'],
            ['name' => trim($validated['name']), 'slug' => $slug],
        );

        foreach (['hi' => 'hi_name', 'hi-Latn' => 'hi_latn_name'] as $locale => $field) {
            $value = trim((string) ($validated[$field] ?? ''));
            if ($value !== '') {
                $tag->translations()->updateOrCreate(
                    ['locale' => $locale],
                    ['name' => $value, 'slug' => $this->uniqueTranslationSlug($locale, $value, $slug.'-'.strtolower($locale))],
                );
            }
        }

        $logger->log('tag.created', "Created tag {$tag->slug}", $tag, [], $request->user());

        return redirect()
            ->route('admin.tags.index')
            ->with('status', 'Tag created.');
    }

    public function update(Request $request, Tag $tag, ActivityLogger $logger): RedirectResponse
    {
        $this->authorize('update', $tag);

        $validated = $request->validate([
            'slug' => ['required', 'string', 'max:120', Rule::unique('tags', 'slug')->ignore($tag->id)],
            'translations' => ['required', 'array'],
            'translations.en.name' => ['required', 'string', 'max:80'],
            'translations.*.name' => ['nullable', 'string', 'max:80'],
        ]);

        $baseSlug = $this->uniqueTagSlug($validated['slug'], $tag->id);
        $tag->update(['slug' => $baseSlug]);

        foreach (array_keys(config('gyanorbit.locales', ['en' => []])) as $locale) {
            $name = trim((string) ($validated['translations'][$locale]['name'] ?? ''));
            if ($name === '') {
                continue;
            }

            $existing = $tag->translations()->where('locale', $locale)->first();
            $fallback = $baseSlug.($locale === 'en' ? '' : '-'.strtolower($locale));
            $trSlug = $this->uniqueTranslationSlug($locale, $name, $fallback, $existing?->id);

            $tag->translations()->updateOrCreate(
                ['locale' => $locale],
                ['name' => $name, 'slug' => $trSlug],
            );
        }

        $logger->log('tag.updated', "Updated tag {$tag->slug}", $tag, [], $request->user());

        return redirect()
            ->route('admin.tags.index')
            ->with('status', 'Tag updated.');
    }

    public function toggle(Request $request, Tag $tag, ActivityLogger $logger): RedirectResponse
    {
        $this->authorize('update', $tag);

        $next = $tag->status === 'active' ? 'inactive' : 'active';
        $tag->update(['status' => $next]);

        $logger->log('tag.toggled', "Tag {$tag->slug} set to {$next}", $tag, [], $request->user());

        return back()->with('status', "Tag {$tag->slug} is now {$next}.");
    }

    public function destroy(Request $request, Tag $tag, ActivityLogger $logger): RedirectResponse
    {
        $this->authorize('delete', $tag);
        $slug = $tag->slug;
        $tag->delete();

        $logger->log('tag.deleted', "Deleted tag {$slug}", null, [], $request->user());

        return redirect()
            ->route('admin.tags.index')
            ->with('status', 'Tag deleted.');
    }

    private function uniqueTagSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'tag';
        $slug = $base;
        $counter = 2;

        while (
            Tag::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    private function uniqueTranslationSlug(string $locale, string $source, string $fallback, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: $fallback;
        $slug = $base;
        $counter = 2;

        while (
            TagTranslation::query()
                ->where('locale', $locale)
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}

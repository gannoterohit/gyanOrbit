<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Category::class);

        return view('admin.categories.index', [
            'categories' => Category::query()
                ->with(['translations', 'parent.translations'])
                ->withCount(['posts', 'children'])
                ->orderBy('parent_id')
                ->orderBy('display_order')
                ->orderBy('id')
                ->get(),
            'locales' => config('gyanorbit.locales', []),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Category::class);

        return view('admin.categories.create', [
            'locales' => config('gyanorbit.locales', []),
            'parents' => Category::query()->with(['translations', 'parent.translations'])->orderBy('display_order')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request, ActivityLogger $logger): RedirectResponse
    {
        $this->authorize('create', Category::class);

        $validated = $request->validate([
            'parent_id' => ['nullable', 'integer', 'exists:categories,id'],
            'slug' => ['nullable', 'string', 'max:120', 'unique:categories,slug'],
            'image_file' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'dimensions:max_width=4096,max_height=4096', 'max:3072'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'display_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'translations' => ['required', 'array'],
            'translations.en.name' => ['required', 'string', 'max:120'],
            'translations.*.name' => ['nullable', 'string', 'max:120'],
            'translations.*.slug' => ['nullable', 'string', 'max:140'],
            'translations.*.description' => ['nullable', 'string', 'max:500'],
            'translations.*.seo_title' => ['nullable', 'string', 'max:160'],
            'translations.*.seo_description' => ['nullable', 'string', 'max:320'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $ext = match ($file->getMimeType()) {
                'image/png' => 'png',
                'image/webp' => 'webp',
                default => 'jpg',
            };
            $fileName = 'cat-'.Str::random(10).'.'.$ext;
            Storage::disk('public')->putFileAs('categories', $file, $fileName);
            $imagePath = 'storage/categories/'.$fileName;
        }

        $category = DB::transaction(function () use ($validated, $imagePath) {
            $baseSlug = $this->uniqueCategorySlug(($validated['slug'] ?? null) ?: $validated['translations']['en']['name']);

            $category = Category::query()->create([
                'parent_id' => ! empty($validated['parent_id']) ? (int) $validated['parent_id'] : null,
                'slug' => $baseSlug,
                'image_path' => $imagePath,
                'status' => $validated['status'],
                'display_order' => (int) ($validated['display_order'] ?? 0),
            ]);

            $this->syncTranslations($category, $validated['translations']);

            return $category;
        });

        $logger->log('category.created', "Created category {$category->slug}", $category, [], $request->user());
        \Illuminate\Support\Facades\Cache::forget(\App\Http\Controllers\SeoController::SITEMAP_CACHE_KEY);

        return redirect()
            ->route('admin.categories.index')
            ->with('status', 'Category created.');
    }

    public function edit(Category $category): View
    {
        $this->authorize('update', $category);
        $category->load('translations');

        return view('admin.categories.edit', [
            'category' => $category,
            'locales' => config('gyanorbit.locales', []),
            'parents' => Category::query()
                ->where('id', '!=', $category->id)
                ->with(['translations', 'parent.translations'])
                ->orderBy('display_order')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function update(Request $request, Category $category, ActivityLogger $logger): RedirectResponse
    {
        $this->authorize('update', $category);

        $validated = $request->validate([
            'parent_id' => ['nullable', 'integer', 'exists:categories,id', Rule::notIn([$category->id])],
            'slug' => ['required', 'string', 'max:120', Rule::unique('categories', 'slug')->ignore($category->id)],
            'image_file' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'dimensions:max_width=4096,max_height=4096', 'max:3072'],
            'remove_image' => ['nullable', 'boolean'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'display_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'translations' => ['required', 'array'],
            'translations.en.name' => ['required', 'string', 'max:120'],
            'translations.*.name' => ['nullable', 'string', 'max:120'],
            'translations.*.slug' => ['nullable', 'string', 'max:140'],
            'translations.*.description' => ['nullable', 'string', 'max:500'],
            'translations.*.seo_title' => ['nullable', 'string', 'max:160'],
            'translations.*.seo_description' => ['nullable', 'string', 'max:320'],
        ]);

        $imagePath = $category->image_path;
        if ($request->boolean('remove_image') && $imagePath) {
            if (str_starts_with($imagePath, 'storage/')) {
                Storage::disk('public')->delete(substr($imagePath, strlen('storage/')));
            }
            $imagePath = null;
        }
        if ($request->hasFile('image_file')) {
            if ($imagePath && str_starts_with($imagePath, 'storage/')) {
                Storage::disk('public')->delete(substr($imagePath, strlen('storage/')));
            }
            $file = $request->file('image_file');
            $ext = match ($file->getMimeType()) {
                'image/png' => 'png',
                'image/webp' => 'webp',
                default => 'jpg',
            };
            $fileName = 'cat-'.Str::random(10).'.'.$ext;
            Storage::disk('public')->putFileAs('categories', $file, $fileName);
            $imagePath = 'storage/categories/'.$fileName;
        }

        DB::transaction(function () use ($category, $validated, $imagePath) {
            $category->update([
                'parent_id' => ! empty($validated['parent_id']) ? (int) $validated['parent_id'] : null,
                'slug' => Str::slug($validated['slug']) ?: $category->slug,
                'image_path' => $imagePath,
                'status' => $validated['status'],
                'display_order' => (int) ($validated['display_order'] ?? 0),
            ]);

            $this->syncTranslations($category, $validated['translations']);
        });

        $logger->log('category.updated', "Updated category {$category->slug}", $category, [], $request->user());
        \Illuminate\Support\Facades\Cache::forget(\App\Http\Controllers\SeoController::SITEMAP_CACHE_KEY);

        return redirect()
            ->route('admin.categories.edit', $category)
            ->with('status', 'Category updated.');
    }

    public function toggle(Request $request, Category $category, ActivityLogger $logger): RedirectResponse
    {
        $this->authorize('update', $category);

        $next = $category->status === 'active' ? 'inactive' : 'active';
        $category->update(['status' => $next]);

        \Illuminate\Support\Facades\Cache::forget(\App\Http\Controllers\SeoController::SITEMAP_CACHE_KEY);
        $logger->log('category.toggled', "Category {$category->slug} set to {$next}", $category, [], $request->user());

        return back()->with('status', "Category {$category->slug} is now {$next}.");
    }

    public function destroy(Request $request, Category $category, ActivityLogger $logger): RedirectResponse
    {
        $this->authorize('delete', $category);
        $slug = $category->slug;
        $category->delete();

        $logger->log('category.deleted', "Deleted category {$slug}", null, [], $request->user());
        \Illuminate\Support\Facades\Cache::forget(\App\Http\Controllers\SeoController::SITEMAP_CACHE_KEY);

        return redirect()
            ->route('admin.categories.index')
            ->with('status', 'Category deleted.');
    }

    /**
     * @param  array<string, array<string, ?string>>  $translations
     */
    private function syncTranslations(Category $category, array $translations): void
    {
        $supported = array_keys(config('gyanorbit.locales', ['en' => []]));

        foreach ($supported as $locale) {
            $row = $translations[$locale] ?? null;
            $name = trim((string) ($row['name'] ?? ''));

            if ($name === '') {
                continue;
            }

            $slugSource = trim((string) ($row['slug'] ?? '')) ?: $name;
            $existing = $category->translations()->where('locale', $locale)->first();
            $slug = $this->uniqueTranslationSlug($locale, $slugSource, $category->slug.'-'.strtolower($locale), $existing?->id);

            $category->translations()->updateOrCreate(
                ['locale' => $locale],
                [
                    'name' => $name,
                    'slug' => $slug,
                    'description' => $row['description'] ?? null,
                    'seo_title' => $row['seo_title'] ?? null,
                    'seo_description' => $row['seo_description'] ?? null,
                ],
            );
        }
    }

    private function uniqueCategorySlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'category';
        $slug = $base;
        $counter = 2;

        while (
            Category::withTrashed()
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
            \App\Models\CategoryTranslation::query()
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

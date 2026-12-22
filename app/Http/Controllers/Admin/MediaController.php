<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Services\Admin\MediaManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MediaController extends Controller
{
    public function editorUpload(Request $request, MediaManager $mediaManager): JsonResponse
    {
        $this->authorize('create', Media::class);

        $validated = $request->validate([
            'image' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
        ]);

        $media = $mediaManager->upload($request->user(), $validated['image']);

        return response()->json([
            'url' => $media->url(),
            'alt' => $media->alt_text ?: $media->original_name,
        ]);
    }
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Media::class);

        $search = trim($request->string('q')->toString());
        $like = '%'.addcslashes($search, '%_\\').'%';

        $media = Media::query()
            ->with('uploader')
            ->when($search !== '', function ($q) use ($like) {
                $q->where(function ($sq) use ($like) {
                    $sq->where('original_name', 'like', $like)
                        ->orWhere('alt_text', 'like', $like);
                });
            })
            ->latest('id')
            ->paginate(24)
            ->withQueryString();

        return view('admin.media.index', [
            'media' => $media,
            'search' => $search,
        ]);
    }

    public function store(Request $request, MediaManager $mediaManager): RedirectResponse
    {
        $this->authorize('create', Media::class);

        $validated = $request->validate([
            'file' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'alt_text' => ['nullable', 'string', 'max:255'],
        ]);

        $mediaManager->upload($request->user(), $validated['file'], $validated['alt_text'] ?? null);

        return redirect()
            ->route('admin.media.index')
            ->with('status', 'Image uploaded.');
    }

    public function update(Request $request, Media $medium, MediaManager $mediaManager): RedirectResponse
    {
        $this->authorize('update', $medium);

        $validated = $request->validate([
            'alt_text' => ['nullable', 'string', 'max:255'],
        ]);

        $mediaManager->updateAlt($request->user(), $medium, $validated['alt_text'] ?? null);

        return redirect()
            ->route('admin.media.index')
            ->with('status', 'Alt text updated.');
    }

    public function toggle(Request $request, Media $medium, \App\Services\ActivityLogger $logger): RedirectResponse
    {
        $this->authorize('update', $medium);

        $next = ! $medium->is_active;
        $medium->update(['is_active' => $next]);

        $state = $next ? 'active' : 'inactive';
        $logger->log('media.toggled', "Media #{$medium->id} set to {$state}", $medium, [], $request->user());

        return back()->with('status', "Image is now {$state}.");
    }

    public function destroy(Request $request, Media $medium, MediaManager $mediaManager): RedirectResponse
    {
        $this->authorize('delete', $medium);
        $mediaManager->delete($request->user(), $medium);

        return redirect()
            ->route('admin.media.index')
            ->with('status', 'Image deleted.');
    }
}

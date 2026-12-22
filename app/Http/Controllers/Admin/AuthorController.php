<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthorController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', User::class);

        $authors = User::query()
            ->with('roles')
            ->withCount('posts')
            ->orderBy('name')
            ->paginate(20);

        return view('admin.authors.index', [
            'authors' => $authors,
        ]);
    }

    public function update(Request $request, User $author, ActivityLogger $logger): RedirectResponse
    {
        $this->authorize('update', $author);

        $validated = $request->validate([
            'job_title' => ['nullable', 'string', 'max:120'],
            'bio' => ['nullable', 'string', 'max:600'],
        ]);

        $author->update($validated);
        $logger->log('author.updated', "Updated author profile for {$author->name}", $author, [], $request->user());

        return redirect()
            ->route('admin.authors.index')
            ->with('status', 'Author profile updated.');
    }
}

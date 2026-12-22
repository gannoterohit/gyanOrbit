<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->hasPermission('comments.manage'), 403);

        $status = $request->string('status')->toString();

        $comments = Comment::query()
            ->with(['post.translations'])
            ->when(in_array($status, ['pending', 'approved', 'spam'], true), fn ($q) => $q->where('status', $status))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.comments.index', [
            'comments' => $comments,
            'status' => $status,
        ]);
    }

    public function update(Request $request, Comment $comment, ActivityLogger $logger): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('comments.manage'), 403);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'approved', 'spam'])],
        ]);

        $comment->update(['status' => $validated['status']]);
        $logger->log('comment.updated', "Marked comment #{$comment->id} as {$validated['status']}", $comment, [], $request->user());

        return back()->with('status', 'Comment status updated.');
    }

    public function destroy(Request $request, Comment $comment, ActivityLogger $logger): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('comments.manage'), 403);
        $comment->delete();
        $logger->log('comment.deleted', "Deleted comment #{$comment->id}", null, [], $request->user());

        return back()->with('status', 'Comment deleted.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->hasPermission('contacts.manage'), 403);

        return view('admin.contacts.index', [
            'messages' => ContactMessage::query()->latest('id')->paginate(20),
            'unreadCount' => ContactMessage::query()->where('is_read', false)->count(),
        ]);
    }

    public function toggleRead(Request $request, ContactMessage $contact): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('contacts.manage'), 403);
        $contact->update(['is_read' => ! $contact->is_read]);

        return back()->with('status', 'Message status updated.');
    }

    public function toggleReplied(Request $request, ContactMessage $contact): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('contacts.manage'), 403);
        $nextReplied = $contact->replied_at === null ? now() : null;
        $contact->update([
            'replied_at' => $nextReplied,
            'is_read' => $nextReplied !== null ? true : $contact->is_read,
        ]);

        return back()->with('status', $nextReplied ? 'Message marked as replied.' : 'Message marked as pending reply.');
    }

    public function destroy(Request $request, ContactMessage $contact): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('contacts.manage'), 403);
        $contact->delete();

        return back()->with('status', 'Message deleted.');
    }
}

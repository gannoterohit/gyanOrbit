<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsletterController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->hasPermission('newsletter.manage'), 403);

        return view('admin.newsletter.index', [
            'subscribers' => NewsletterSubscriber::query()->latest('id')->paginate(25),
            'activeCount' => NewsletterSubscriber::query()->where('status', 'active')->count(),
        ]);
    }

    public function toggle(Request $request, NewsletterSubscriber $subscriber): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('newsletter.manage'), 403);

        $next = $subscriber->status === 'active' ? 'unsubscribed' : 'active';
        $subscriber->update([
            'status' => $next,
            'unsubscribed_at' => $next === 'unsubscribed' ? now() : null,
        ]);

        return back()->with('status', 'Subscriber status updated.');
    }

    public function destroy(Request $request, NewsletterSubscriber $subscriber): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('newsletter.manage'), 403);
        $subscriber->delete();

        return back()->with('status', 'Subscriber removed.');
    }
}

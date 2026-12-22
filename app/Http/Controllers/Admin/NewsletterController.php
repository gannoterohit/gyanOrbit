<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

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

    public function export(Request $request): StreamedResponse
    {
        abort_unless($request->user()->hasPermission('newsletter.manage'), 403);

        $fileName = 'gyanorbit-newsletter-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Email', 'Status', 'Subscribed At', 'Unsubscribed At']);

            NewsletterSubscriber::query()->orderByDesc('id')->chunk(500, function ($rows) use ($handle): void {
                foreach ($rows as $row) {
                    $email = $row->email;
                    if (preg_match('/^[=+\-@\t\r]/', $email)) {
                        $email = "'".$email;
                    }
                    fputcsv($handle, [
                        $email,
                        $row->status,
                        $row->subscribed_at?->toDateTimeString() ?? '',
                        $row->unsubscribed_at?->toDateTimeString() ?? '',
                    ]);
                }
            });

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function destroy(Request $request, NewsletterSubscriber $subscriber): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('newsletter.manage'), 403);
        $subscriber->delete();

        return back()->with('status', 'Subscriber removed.');
    }
}

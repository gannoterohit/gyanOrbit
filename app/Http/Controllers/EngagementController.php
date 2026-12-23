<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use App\Models\Post;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class EngagementController extends Controller
{
    public function subscribe(Request $request): RedirectResponse
    {
        // Honeypot spam check
        if ($request->filled('website')) {
            return back()->with('newsletter_status', 'Thank you for subscribing.');
        }

        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:160'],
        ]);

        $email = Str::lower(trim($validated['email']));
        $existing = NewsletterSubscriber::query()->where('email', $email)->first();

        if ($existing) {
            if ($existing->status === 'unsubscribed') {
                $existing->update([
                    'status' => 'active',
                    'subscribed_at' => now(),
                    'unsubscribed_at' => null,
                ]);
            }

            return back()->with('newsletter_status', 'You are subscribed to GyanOrbit updates.');
        }

        NewsletterSubscriber::query()->create([
            'email' => $email,
            'status' => 'active',
            'unsubscribe_token' => Str::random(48),
            'subscribed_at' => now(),
        ]);

        return back()->with('newsletter_status', 'Thank you for subscribing to GyanOrbit.');
    }

    public function unsubscribe(string $token): RedirectResponse
    {
        $subscriber = NewsletterSubscriber::query()->where('unsubscribe_token', $token)->firstOrFail();

        $subscriber->update([
            'status' => 'unsubscribed',
            'unsubscribed_at' => now(),
        ]);

        return redirect()
            ->route('home')
            ->with('newsletter_status', 'You have been unsubscribed from GyanOrbit emails.');
    }

    public function contact(Request $request): RedirectResponse
    {
        // Honeypot spam check
        if ($request->filled('website')) {
            return back()->with('contact_status', 'Your message has been received.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:160'],
            'inquiry_type' => ['required', Rule::in(array_keys(ContactMessage::INQUIRY_TYPES))],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        $contact = ContactMessage::query()->create([
            'name' => trim($validated['name']),
            'email' => Str::lower(trim($validated['email'])),
            'inquiry_type' => $validated['inquiry_type'],
            'subject' => trim($validated['subject']),
            'message' => trim($validated['message']),
            'ip_address' => $request->ip(),
        ]);

        $notifyEmail = trim((string) Setting::value('contact_email', ''));
        if ($notifyEmail !== '' && filter_var($notifyEmail, FILTER_VALIDATE_EMAIL)) {
            try {
                Mail::raw(
                    "New contact inquiry on GyanOrbit:\n\nFrom: {$contact->name} ({$contact->email})\nType: {$contact->inquiry_type}\nSubject: {$contact->subject}\n\n{$contact->message}",
                    function ($message) use ($notifyEmail, $contact): void {
                        $message->to($notifyEmail)
                            ->replyTo($contact->email, $contact->name)
                            ->subject('[GyanOrbit Contact] '.$contact->subject);
                    },
                );
            } catch (Throwable) {
                // Keep contact form submission reliable even if SMTP fails temporarily.
            }
        }

        return back()->with('contact_status', 'Thank you! Your message has been sent to the GyanOrbit team.');
    }

    public function comment(Request $request, Post $post): RedirectResponse
    {
        if (! $post->allow_comments) {
            abort(403, 'Comments are closed for this article.');
        }

        // Honeypot spam check
        if ($request->filled('website')) {
            return back()->with('comment_status', 'Your comment has been submitted for moderation.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:160'],
            'body' => ['required', 'string', 'max:1500'],
        ]);

        Comment::query()->create([
            'post_id' => $post->id,
            'name' => trim($validated['name']),
            'email' => Str::lower(trim($validated['email'])),
            'body' => trim($validated['body']),
            'status' => 'pending',
            'ip_address' => $request->ip(),
        ]);

        return back()->with('comment_status', 'Thank you! Your comment is awaiting moderation.');
    }

    public function feedback(Request $request, Post $post): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'vote' => ['required', 'in:yes,no'],
        ]);

        $key = "article_feedback.{$post->id}";
        if ($request->session()->has($key)) {
            return response()->json([
                'ok' => false,
                'message' => 'You already shared feedback for this article.',
                'yes' => (int) $post->helpful_yes,
                'no' => (int) $post->helpful_no,
            ]);
        }

        $column = $validated['vote'] === 'yes' ? 'helpful_yes' : 'helpful_no';
        $post->timestamps = false;
        $post->increment($column);
        $post->timestamps = true;
        $request->session()->put($key, $validated['vote']);
        $post->refresh();

        return response()->json([
            'ok' => true,
            'message' => 'Thanks for your feedback!',
            'yes' => (int) $post->helpful_yes,
            'no' => (int) $post->helpful_no,
        ]);
    }
}

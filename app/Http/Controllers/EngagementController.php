<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\CommentLike;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use App\Models\Post;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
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

        return redirect()->route('thank-you', ['type' => 'newsletter']);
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
            } catch (Throwable $e) {
                // Keep contact form submission reliable even if SMTP fails temporarily.
                Log::warning('Contact notification email failed: '.$e->getMessage(), ['contact_id' => $contact->id]);
            }
        }

        return redirect()->route('thank-you', ['type' => 'contact']);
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
            'parent_id' => ['nullable', 'integer', 'exists:comments,id'],
        ]);

        $parentId = $validated['parent_id'] ?? null;
        if ($parentId) {
            $parent = Comment::query()->find($parentId);
            abort_if(! $parent || $parent->post_id !== $post->id || $parent->status !== 'approved', 404);
            // Keep replies 1-level deep so nested replies always remain visible in UI.
            if ($parent->parent_id !== null) {
                $parentId = $parent->parent_id;
            }
        }

        Comment::query()->create([
            'post_id' => $post->id,
            'parent_id' => $parentId,
            'name' => trim($validated['name']),
            'email' => Str::lower(trim($validated['email'])),
            'body' => trim($validated['body']),
            'status' => 'pending',
            'ip_address' => $request->ip(),
        ]);

        return back()->with('comment_status', 'Thank you! Your comment is awaiting moderation.');
    }

    public function commentLike(Request $request, Comment $comment): \Illuminate\Http\JsonResponse
    {
        abort_if($comment->status !== 'approved', 404);

        $validated = $request->validate([
            'vote' => ['required', 'in:like'],
        ]);

        $visitorId = $request->session()->get('visitor_id');
        if (! $visitorId) {
            $visitorId = \Illuminate\Support\Str::uuid()->toString();
            $request->session()->put('visitor_id', $visitorId);
        }

        $existing = CommentLike::query()->where('comment_id', $comment->id)->where('visitor_id', $visitorId)->first();
        if ($existing) {
            $existing->delete();
            $comment->decrement('like_count');
            $comment->refresh();
            return response()->json([
                'ok' => true,
                'liked' => false,
                'likes' => (int) max(0, $comment->like_count),
            ]);
        }

        CommentLike::query()->create([
            'comment_id' => $comment->id,
            'visitor_id' => $visitorId,
        ]);
        $comment->increment('like_count');

        return response()->json([
            'ok' => true,
            'liked' => true,
            'likes' => (int) $comment->like_count,
        ]);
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
